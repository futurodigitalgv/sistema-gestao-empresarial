<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TestarWebhookEspecifico extends Command
{
    protected $signature = 'testar:webhook-especifico';
    protected $description = 'Testa especificamente o webhook do Mercado Pago';

    public function handle()
    {
        $this->info('=== TESTANDO WEBHOOK ESPECÍFICO ===');
        
        // URLs do webhook
        $webhookUrls = [
            'Direto' => 'https://minhagestaopro.com/webhook-mercadopago.php',
            'API' => 'https://minhagestaopro.com/api/webhook/mercadopago',
            'Alternativo' => 'https://minhagestaopro.com/webhook/mercadopago/alt'
        ];
        
        // Dados de teste do webhook
        $webhookData = [
            'type' => 'payment',
            'data' => [
                'id' => '123456789'
            ],
            'live_mode' => false,
            'user_id' => '123456',
            'api_version' => 'v1'
        ];
        
        foreach ($webhookUrls as $nome => $url) {
            $this->info("\n🔗 Testando {$nome}: {$url}");
            
            try {
                $response = Http::timeout(10)
                    ->withHeaders([
                        'Content-Type' => 'application/json',
                        'User-Agent' => 'MercadoPago-Webhook-Test'
                    ])
                    ->post($url, $webhookData);
                
                $this->info("   Status: {$response->status()}");
                $this->info("   Response: " . substr($response->body(), 0, 200));
                
                if ($response->successful()) {
                    $this->info("   ✅ {$nome}: Funcionando");
                } else {
                    $this->error("   ❌ {$nome}: Erro {$response->status()}");
                }
                
            } catch (\Exception $e) {
                $this->error("   ❌ {$nome}: Exceção - " . $e->getMessage());
            }
        }
        
        $this->info("\n📋 Verificando logs...");
        $this->verificarLogs();
        
        $this->info("\n✅ Teste de webhook concluído!");
        return 0;
    }
    
    private function verificarLogs()
    {
        $logFiles = [
            'Laravel' => storage_path('logs/laravel.log'),
            'Webhook' => storage_path('logs/webhook-mercadopago.log'),
            'Webhook Error' => storage_path('logs/webhook-mercadopago-error.log')
        ];
        
        foreach ($logFiles as $nome => $arquivo) {
            if (file_exists($arquivo)) {
                $size = filesize($arquivo);
                $this->info("   📄 {$nome}: " . number_format($size) . " bytes");
                
                // Mostrar últimas linhas
                $lines = file($arquivo);
                $lastLines = array_slice($lines, -3);
                foreach ($lastLines as $line) {
                    $this->info("      " . trim($line));
                }
            } else {
                $this->info("   ❌ {$nome}: Arquivo não encontrado");
            }
        }
    }
} 