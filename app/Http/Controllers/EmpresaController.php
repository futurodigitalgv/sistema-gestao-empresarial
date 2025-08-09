<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use phpseclib3\Net\SFTP;
use Illuminate\Support\Facades\Log;

class EmpresaController extends Controller
{
    public function edit()
    {
        // Supondo que os dados da empresa estejam no usuário logado
        $user = Auth::user();
        $credencial = $user->credencial ?? null;
        return view('empresa.edit', compact('user', 'credencial'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $credencial = $user->credencial ?? null;

        if ($credencial) {
            $data = $request->all();
            // Normaliza CNPJ e CPF
            if ($request->filled('cnpj')) {
                $data['cnpj'] = preg_replace('/\D/', '', $request->input('cnpj'));
            }
            if ($request->filled('cpf')) {
                $data['cpf'] = preg_replace('/\D/', '', $request->input('cpf'));
            }
            // Garante que codigo_ibge seja atualizado (pode ser null)
            $data['codigo_ibge'] = $request->input('codigo_ibge');
            // Salva o certificado digital no storage privado, se enviado
            if ($request->hasFile('certificado_digital')) {
                // Remove o antigo, se existir
                if ($credencial->certificado_digital && \Storage::disk('private')->exists($credencial->certificado_digital)) {
                    \Storage::disk('private')->delete($credencial->certificado_digital);
                }
                $file = $request->file('certificado_digital');
                $senha = $request->input('senha_certificado');
                $ext = strtolower($file->getClientOriginalExtension());
                if (!$ext) {
                    $ext = 'pfx';
                }
                $filename = uniqid() . '.' . $ext;
                $path = $file->storeAs('', $filename, 'private');
                @chmod(storage_path('app/certificados/' . $filename), 0644);
                $tipo = null;
                $valido = false;
                $mensagem = '';
                // Use sempre o Storage para ler o arquivo
                if (\Storage::disk('private')->exists($filename)) {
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
                } else {
                    $mensagem = 'Arquivo de certificado não encontrado após upload.';
                }
                if ($valido) {
                    $data['certificado_digital'] = $filename;
                    // Envio automático para a VPS via SFTP (novo trecho com logging)
                    try {
                        $vpsHost = env('VPS_HOST');
                        $vpsUser = env('VPS_USER');
                        $vpsPass = env('VPS_PASS');
                        $credencialId = $credencial->id ?? 'sem_credencial';
                        $remoteFileName = $credencialId . '_' . $filename;
                        $remotePath = env('VPS_CERT_PATH') . $remoteFileName;
                        Log::info('Tentando enviar certificado para VPS (EmpresaController)', [
                            'credencial_id' => $credencialId,
                            'arquivo_local' => storage_path('app/private/' . $filename),
                            'arquivo_remoto' => $remotePath
                        ]);
                        $sftp = new SFTP($vpsHost);
                        if (!$sftp->login($vpsUser, $vpsPass)) {
                            Log::error('Falha ao conectar na VPS via SFTP', ['host' => $vpsHost, 'user' => $vpsUser]);
                        } else {
                            $fileContent = \Storage::disk('private')->get($filename);
                            if (!$sftp->put($remotePath, $fileContent)) {
                                Log::error('Falha ao enviar o certificado para a VPS', ['arquivo_remoto' => $remotePath]);
                            } else {
                                Log::info('Certificado enviado com sucesso para a VPS', ['arquivo_remoto' => $remotePath]);
                            }
                        }
                    } catch (\Exception $e) {
                        Log::error('Erro ao enviar certificado para a VPS', ['exception' => $e->getMessage()]);
                    }
                    // Fim do trecho novo
                    // Aqui você pode salvar a senha de forma segura no banco, se desejar
                    session(['certificado_feedback' => ['success' => true, 'message' => "Certificado $tipo válido e salvo com sucesso!"]]);
                } else {
                    \Storage::disk('private')->delete($filename);
                    session(['certificado_feedback' => ['success' => false, 'message' => $mensagem]]);
                    return redirect()->route('empresa.edit');
                }
            }
            \Log::info('EmpresaController update - dados recebidos:', $data);
            $credencial->update($data);
            // Se for AJAX, retorna JSON
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Certificado e senha salvos com sucesso!']);
            }
        }

        // Upload do logo
        if ($request->hasFile('logo_empresa')) {
            $logo = $request->file('logo_empresa');
            // Garante que a pasta existe
            Storage::makeDirectory('public/logo');
            // Salva a logo com o nome correto
            $logo->storeAs('public/logo', 'logo_4.jpg');
        }

        return redirect()->route('empresa.edit')->with('success', 'Dados atualizados com sucesso!');
    }
}