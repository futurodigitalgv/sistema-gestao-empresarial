<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NFeService
{
    /**
     * Emite uma NFC-e (modelo 65) para a venda informada.
     * (Implementação real dos dados será feita em etapas)
     */
    public function emitirNFe($dados)
    {
        $url = config('services.nfe_api.url');
        
        // Log da URL para debug
        Log::info('URL do microserviço NFe:', ['url' => $url]);
        
        if (!$url) {
            Log::error('URL do microserviço NFe não configurada');
            return [
                'success' => false,
                'message' => 'URL do microserviço NFe não configurada'
            ];
        }
        
        try {
            $response = Http::timeout(60)->post($url, $dados);
            
            // Log da resposta para debug
            Log::info('Resposta do microserviço NFe:', [
                'status' => $response->status(),
                'body' => $response->body(),
                'json' => $response->json()
            ]);
            
            // Verifica se a resposta foi bem-sucedida
            if (!$response->successful()) {
                return [
                    'success' => false,
                    'message' => 'Erro na comunicação com o microserviço: HTTP ' . $response->status()
                ];
            }
            
            // Tenta obter o JSON da resposta
            $resultado = $response->json();
            
            // Verifica se a resposta é válida
            if (!is_array($resultado)) {
                Log::error('Resposta inválida do microserviço NFe', ['resposta' => $resultado]);
                return [
                    'success' => false,
                    'message' => 'Resposta inválida do microserviço de NFe'
                ];
            }
            
            // Verifica se tem a chave 'success'
            if (!isset($resultado['success'])) {
                Log::error('Resposta sem chave success do microserviço NFe', ['resposta' => $resultado]);
                return [
                    'success' => false,
                    'message' => 'Resposta incompleta do microserviço de NFe'
                ];
            }
            
            return $resultado;
            
        } catch (\Exception $e) {
            Log::error('Erro ao comunicar com o microserviço de NFe', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'success' => false,
                'message' => 'Erro ao comunicar com o microserviço de NFe: ' . $e->getMessage()
            ];
        }
    }
} 