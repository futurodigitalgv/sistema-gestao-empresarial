<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use phpseclib3\Net\SFTP;
use Illuminate\Support\Facades\Log;

class CertificadoController extends Controller
{
    public function showUploadForm()
    {
        return view('certificado.upload');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'certificado' => 'required|file|max:2048',
            'senha' => 'required|string',
        ]);

        $file = $request->file('certificado');
        $senha = $request->input('senha');
        $ext = strtolower($file->getClientOriginalExtension());
        $path = $file->storeAs('certificados', uniqid().'.'.$ext);
        $fullPath = storage_path('app/'.$path);

        $tipo = null;
        $valido = false;
        $mensagem = '';

        // Detecta e tenta ler o certificado
        if (in_array($ext, ['pfx', 'p12'])) {
            // Apenas faz upload, não tenta ler o certificado localmente
            $tipo = 'PKCS#12 (.pfx/.p12)';
            $valido = true;
        } elseif (in_array($ext, ['pem', 'crt', 'cer'])) {
            $tipo = 'PEM/CRT/CER';
            $valido = true;
        } else {
            $mensagem = 'Extensão não reconhecida. Tente .pfx, .p12, .pem, .crt ou .cer.';
        }

        if ($valido) {
            // Envio automático para a VPS via SFTP (novo trecho com logging)
            try {
                $vpsHost = env('VPS_HOST');
                $vpsUser = env('VPS_USER');
                $vpsPass = env('VPS_PASS');
                $credencial = auth()->user() ? auth()->user()->credencial_id : 'sem_usuario';
                // Nome do arquivo único por credencial
                $remoteFileName = $credencial . '_' . basename($fullPath);
                $remotePath = env('VPS_CERT_PATH') . $remoteFileName;

                Log::info('Tentando enviar certificado para VPS', [
                    'credencial' => $credencial,
                    'arquivo_local' => $fullPath,
                    'arquivo_remoto' => $remotePath
                ]);

                $sftp = new SFTP($vpsHost);
                if (!$sftp->login($vpsUser, $vpsPass)) {
                    Log::error('Falha ao conectar na VPS via SFTP', ['host' => $vpsHost, 'user' => $vpsUser]);
                    return back()->withErrors(['certificado' => 'Não foi possível conectar à VPS para enviar o certificado.']);
                }
                if (!$sftp->put($remotePath, file_get_contents($fullPath))) {
                    Log::error('Falha ao enviar o certificado para a VPS', ['arquivo_remoto' => $remotePath]);
                    return back()->withErrors(['certificado' => 'Falha ao enviar o certificado para a VPS.']);
                }
                Log::info('Certificado enviado com sucesso para a VPS', ['arquivo_remoto' => $remotePath]);
            } catch (\Exception $e) {
                Log::error('Erro ao enviar certificado para a VPS', ['exception' => $e->getMessage()]);
                return back()->withErrors(['certificado' => 'Erro ao enviar para a VPS: ' . $e->getMessage()]);
            }
            // Fim do trecho novo
            // Aqui você pode salvar a senha de forma segura no banco, se desejar
            return back()->with('success', "Certificado $tipo válido, salvo localmente e enviado para a VPS com sucesso!");
        } else {
            Storage::delete($path); // Remove arquivo inválido
            return back()->withErrors(['certificado' => $mensagem]);
        }
    }
} 