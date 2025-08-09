<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ProcessarWebhookManual extends Command
{
    protected $signature = 'webhook:processar-manual {merchant_order_id}';
    protected $description = 'Processa manualmente um webhook do Mercado Pago';

    public function handle()
    {
        $merchantOrderId = $this->argument('merchant_order_id');
        
        $this->info("=== PROCESSANDO WEBHOOK MANUALMENTE ===");
        $this->info("Merchant Order ID: {$merchantOrderId}");
        
        try {
            // Buscar merchant order na API do Mercado Pago
            $accessToken = config('mercadopago.access_token');
            
            $this->info("Buscando merchant order na API...");
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://api.mercadopago.com/merchant_orders/{$merchantOrderId}");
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
                $merchantOrder = json_decode($response, true);
                $this->info("✅ Merchant order obtida da API");
                
                if (isset($merchantOrder['payments']) && count($merchantOrder['payments']) > 0) {
                    $paymentId = $merchantOrder['payments'][0]['id'];
                    $externalReference = $merchantOrder['external_reference'];
                    
                    $this->info("Payment ID: {$paymentId}");
                    $this->info("External Reference (Credencial ID): {$externalReference}");
                    
                    // Buscar dados do pagamento
                    $this->info("Buscando dados do pagamento...");
                    
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, "https://api.mercadopago.com/v1/payments/{$paymentId}");
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, [
                        'Authorization: Bearer ' . $accessToken,
                        'Content-Type: application/json'
                    ]);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
                    
                    $paymentResponse = curl_exec($ch);
                    $paymentHttpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                    curl_close($ch);
                    
                    if ($paymentHttpCode === 200) {
                        $payment = json_decode($paymentResponse, true);
                        $status = $payment['status'];
                        $amount = $payment['transaction_amount'];
                        
                        $this->info("Status do pagamento: {$status}");
                        $this->info("Valor: R$ {$amount}");
                        
                        // Se pagamento aprovado, ativar credencial
                        if ($status === 'approved') {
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
                            $novaDataExpiracao = date('Y-m-d', strtotime("+{$dias} days"));
                            
                            $this->info("Plano determinado: {$plano} ({$dias} dias)");
                            $this->info("Nova data de expiração: {$novaDataExpiracao}");
                            
                            // Verificar credencial atual
                            $credencial = DB::table('credenciais')->where('id', $externalReference)->first();
                            
                            if ($credencial) {
                                $this->info("=== CREDENCIAL ENCONTRADA ===");
                                $this->info("Nome: {$credencial->nome}");
                                $this->info("Status atual: " . ($credencial->ativo ? 'Ativo' : 'Inativo'));
                                $this->info("Data atual: {$credencial->data_expiracao}");
                                
                                if ($this->confirm("Deseja ativar esta credencial?")) {
                                    // Atualizar credencial no banco
                                    $result = DB::table('credenciais')
                                        ->where('id', $externalReference)
                                        ->update([
                                            'ativo' => 1,
                                            'data_expiracao' => $novaDataExpiracao,
                                            'plano' => $plano,
                                            'isenta' => 0
                                        ]);
                                    
                                    if ($result) {
                                        $this->info("🎉 CREDENCIAL ATIVADA COM SUCESSO!");
                                        $this->info("- ID: {$externalReference}");
                                        $this->info("- Plano: {$plano}");
                                        $this->info("- Nova expiração: {$novaDataExpiracao}");
                                        return 0;
                                    } else {
                                        $this->error("❌ Erro ao atualizar credencial no banco");
                                        return 1;
                                    }
                                } else {
                                    $this->info("Operação cancelada pelo usuário.");
                                    return 0;
                                }
                            } else {
                                $this->error("❌ Credencial não encontrada no banco (ID: {$externalReference})");
                                return 1;
                            }
                        } else {
                            $this->warn("Pagamento não está aprovado: {$status}");
                            return 0;
                        }
                    } else {
                        $this->error("❌ Erro ao buscar dados do pagamento (HTTP {$paymentHttpCode})");
                        $this->error("Resposta: {$paymentResponse}");
                        return 1;
                    }
                } else {
                    $this->warn("Merchant order não tem payments");
                    return 0;
                }
            } else {
                $this->error("❌ Erro ao buscar merchant order (HTTP {$httpCode})");
                $this->error("Resposta: {$response}");
                return 1;
            }
            
        } catch (\Exception $e) {
            $this->error("❌ Erro: " . $e->getMessage());
            return 1;
        }
    }
}