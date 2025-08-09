<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestarWebhookSimples extends Command
{
    protected $signature = 'webhook:testar-simples {merchant_order_id}';
    protected $description = 'Testa o webhook simples simulando o Mercado Pago';

    public function handle()
    {
        $merchantOrderId = $this->argument('merchant_order_id');
        
        $this->info("=== TESTANDO WEBHOOK SIMPLES ===");
        $this->info("Merchant Order ID: {$merchantOrderId}");
        
        // Simular dados do webhook
        $webhookData = [
            'resource' => "https://api.mercadolibre.com/merchant_orders/{$merchantOrderId}",
            'topic' => 'merchant_order'
        ];
        
        // Simular variáveis $_SERVER
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['REQUEST_URI'] = '/webhook-mercadopago-simples.php';
        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
        $_SERVER['HTTP_USER_AGENT'] = 'Test Agent';
        
        // Simular input
        $originalInput = file_get_contents('php://input');
        
        // Temporariamente sobrescrever php://input
        $inputData = json_encode($webhookData);
        
        // Capturar output
        ob_start();
        
        // Definir $data diretamente para o teste
        $data = $webhookData;
        
        // Log
        $logFile = storage_path('logs/webhook-mercadopago.log');
        $logEntry = "\n=== TESTE WEBHOOK SIMPLES - " . date('Y-m-d H:i:s') . " ===\n";
        $logEntry .= "Merchant Order ID: {$merchantOrderId}\n";
        $logEntry .= "Dados: " . json_encode($data) . "\n";
        file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
        
        // Processar merchant_order
        if (isset($data['topic']) && $data['topic'] === 'merchant_order') {
            $merchantOrderIdFromData = isset($data['resource']) ? basename($data['resource']) : null;
            
            if ($merchantOrderIdFromData) {
                $this->info("Processando merchant_order: {$merchantOrderIdFromData}");
                
                // Configurações do banco
                $host = config('database.connections.mysql.host');
                $dbname = config('database.connections.mysql.database');
                $username = config('database.connections.mysql.username');
                $password = config('database.connections.mysql.password');
                
                try {
                    // Conectar ao banco
                    $pdo = new \PDO("mysql:host={$host};dbname={$dbname}", $username, $password);
                    $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
                    
                    $this->info("✅ Conectado ao banco de dados");
                    
                    // Buscar merchant order na API do Mercado Pago
                    $accessToken = config('mercadopago.access_token');
                    
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, "https://api.mercadopago.com/merchant_orders/{$merchantOrderIdFromData}");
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
                                    
                                    // Atualizar credencial no banco
                                    $sql = "UPDATE credenciais SET ativo = 1, data_expiracao = ?, plano = ?, isenta = 0 WHERE id = ?";
                                    $stmt = $pdo->prepare($sql);
                                    $result = $stmt->execute([$novaDataExpiracao, $plano, $externalReference]);
                                    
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
                                    $this->warn("Pagamento não está aprovado: {$status}");
                                    return 0;
                                }
                            } else {
                                $this->error("❌ Erro ao buscar dados do pagamento (HTTP {$paymentHttpCode})");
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
        
        return 0;
    }
}