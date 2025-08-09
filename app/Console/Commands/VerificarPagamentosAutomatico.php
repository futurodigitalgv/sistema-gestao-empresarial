<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class VerificarPagamentosAutomatico extends Command
{
    protected $signature = 'pagamentos:verificar-automatico';
    protected $description = 'Verifica automaticamente pagamentos aprovados e ativa credenciais';

    public function handle()
    {
        Log::info('=== VERIFICAÇÃO AUTOMÁTICA DE PAGAMENTOS INICIADA ===');
        
        try {
            // Buscar credenciais inativas que podem ter pagamentos pendentes
            $credenciais = DB::table('credenciais')
                ->where('ativo', 0)
                ->where('data_expiracao', '<=', now())
                ->get();
            
            Log::info('Credenciais encontradas para verificação', ['count' => $credenciais->count()]);
            
            foreach ($credenciais as $credencial) {
                $this->verificarPagamentosCredencial($credencial->id);
            }
            
            Log::info('=== VERIFICAÇÃO AUTOMÁTICA CONCLUÍDA ===');
            return 0;
            
        } catch (\Exception $e) {
            Log::error('Erro na verificação automática de pagamentos', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }
    }
    
    private function verificarPagamentosCredencial($credencialId)
    {
        try {
            Log::info("Verificando pagamentos para credencial {$credencialId}");
            
            $accessToken = config('mercadopago.access_token');
            
            // Buscar pagamentos por external_reference
            $url = "https://api.mercadopago.com/v1/payments/search";
            $params = [
                'external_reference' => $credencialId,
                'sort' => 'date_created',
                'criteria' => 'desc',
                'range' => 'date_created',
                'begin_date' => now()->subDays(7)->toISOString(), // Últimos 7 dias
                'end_date' => now()->toISOString()
            ];
            
            $queryString = http_build_query($params);
            $fullUrl = $url . '?' . $queryString;
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $fullUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: application/json'
            ]);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode === 200) {
                $data = json_decode($response, true);
                $pagamentos = $data['results'] ?? [];
                
                Log::info("Pagamentos encontrados para credencial {$credencialId}", ['count' => count($pagamentos)]);
                
                foreach ($pagamentos as $payment) {
                    if ($payment['status'] === 'approved') {
                        Log::info("Pagamento aprovado encontrado", [
                            'payment_id' => $payment['id'],
                            'amount' => $payment['transaction_amount'],
                            'date_approved' => $payment['date_approved']
                        ]);
                        
                        // Verificar se a credencial ainda não foi ativada
                        $credencial = DB::table('credenciais')->where('id', $credencialId)->first();
                        
                        if ($credencial && !$credencial->ativo) {
                            $this->ativarCredencial($credencial, $payment['transaction_amount']);
                            return; // Sair após ativar
                        }
                    }
                }
            } else {
                Log::warning("Erro ao buscar pagamentos para credencial {$credencialId}", [
                    'http_code' => $httpCode,
                    'response' => $response
                ]);
            }
            
        } catch (\Exception $e) {
            Log::error("Erro ao verificar pagamentos da credencial {$credencialId}", [
                'error' => $e->getMessage()
            ]);
        }
    }
    
    private function ativarCredencial($credencial, $amount)
    {
        try {
            // Determinar plano baseado no valor
            $plano = 'teste';
            if ($amount == 0.50) $plano = 'teste';
            elseif ($amount == 29.90) $plano = 'mensal';
            elseif ($amount == 149.90) $plano = 'semestral';
            elseif ($amount == 299.90) $plano = 'anual';
            
            // Calcular nova data
            $diasPlano = [
                'mensal' => 30,
                'semestral' => 180,
                'anual' => 365,
                'teste' => 1,
            ];
            
            $dias = $diasPlano[$plano] ?? 1;
            $novaDataExpiracao = now()->addDays($dias)->format('Y-m-d');
            
            // Atualizar credencial
            $result = DB::table('credenciais')
                ->where('id', $credencial->id)
                ->update([
                    'ativo' => 1,
                    'data_expiracao' => $novaDataExpiracao,
                    'plano' => $plano,
                    'isenta' => 0,
                    'updated_at' => now()
                ]);
            
            if ($result) {
                Log::info('🎉 CREDENCIAL ATIVADA AUTOMATICAMENTE!', [
                    'credencial_id' => $credencial->id,
                    'credencial_nome' => $credencial->nome,
                    'plano' => $plano,
                    'nova_data_expiracao' => $novaDataExpiracao,
                    'valor_pago' => $amount
                ]);
                
                return true;
            } else {
                Log::error('Falha ao atualizar credencial no banco', [
                    'credencial_id' => $credencial->id
                ]);
                return false;
            }
            
        } catch (\Exception $e) {
            Log::error('Erro ao ativar credencial', [
                'credencial_id' => $credencial->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
}