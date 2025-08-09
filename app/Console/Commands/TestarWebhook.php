<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\WebhookController;

class TestarWebhook extends Command
{
    protected $signature = 'testar:webhook {--live=true} {--local} {--legacy} {--direct}';
    protected $description = 'Testa o webhook do Mercado Pago';

    public function handle()
    {
        $this->info('=== TESTANDO WEBHOOK MERCADO PAGO ===');
        
        $liveMode = $this->option('live') === 'true';
        $isLocal = $this->option('local');
        $useLegacy = $this->option('legacy');
        $directTest = $this->option('direct');
        
        if ($directTest) {
            $this->testarWebhookDireto();
            return 0;
        }
        
        // URL baseada no ambiente
        if ($isLocal) {
            $webhookUrl = 'http://localhost:8000/api/webhook/mercadopago';
        } else {
            if ($useLegacy) {
                $webhookUrl = 'https://minhagestaopro.com/webhook/mercadopago';
            } else {
                $webhookUrl = 'https://minhagestaopro.com/api/webhook/mercadopago';
            }
        }
        
        $this->info("URL do Webhook: {$webhookUrl}");
        $this->info("Live Mode: " . ($liveMode ? 'true' : 'false'));
        $this->info("Local: " . ($isLocal ? 'true' : 'false'));
        $this->info("Legacy Route: " . ($useLegacy ? 'true' : 'false'));
        
        // Dados de teste do webhook
        $webhookData = [
            'action' => 'payment.updated',
            'api_version' => 'v1',
            'data' => ['id' => '123456'],
            'date_created' => now()->toISOString(),
            'id' => '123456',
            'live_mode' => $liveMode,
            'type' => 'payment',
            'user_id' => 199806965
        ];
        
        $this->info('Enviando dados de teste...');
        $this->line('Dados: ' . json_encode($webhookData, JSON_PRETTY_PRINT));
        
        try {
            // Configurar HTTP client
            $http = Http::timeout(30);
            
            // Se não for local, ignorar SSL para teste
            if (!$isLocal) {
                $http = $http->withoutVerifying();
            }
            
            $response = $http->post($webhookUrl, $webhookData);
            
            $this->info('=== RESPOSTA DO WEBHOOK ===');
            $this->info("Status Code: {$response->status()}");
            $this->info("Headers: " . json_encode($response->headers(), JSON_PRETTY_PRINT));
            $this->info("Body: " . $response->body());
            
            if ($response->successful()) {
                $this->info('✅ Webhook funcionando corretamente!');
            } else {
                $this->error('❌ Webhook retornou erro: ' . $response->status());
                
                // Se for erro 419, mostrar informações adicionais
                if ($response->status() === 419) {
                    $this->error('🔍 Erro 419 - Possível problema de CSRF');
                    $this->info('Verificando logs de CSRF...');
                    
                    // Verificar logs de CSRF
                    $csrfLog = storage_path('logs/csrf-error.log');
                    if (file_exists($csrfLog)) {
                        $this->info('Últimas entradas do log CSRF:');
                        $this->line(file_get_contents($csrfLog));
                    }
                }
            }
            
        } catch (\Exception $e) {
            $this->error('❌ Erro ao testar webhook: ' . $e->getMessage());
            Log::error('Erro ao testar webhook', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
        
        $this->info('=== VERIFICANDO LOGS ===');
        $this->info('Logs do webhook: storage/logs/webhook-mercadopago.log');
        $this->info('Logs de erro: storage/logs/webhook-mercadopago-error.log');
        $this->info('Logs de CSRF: storage/logs/csrf-error.log');
        
        return 0;
    }
    
    private function testarWebhookDireto()
    {
        $this->info('=== TESTE DIRETO DO WEBHOOK ===');
        
        // Dados de teste realistas
        $webhookData = [
            'action' => 'payment.updated',
            'api_version' => 'v1',
            'data' => ['id' => '123456789'],
            'date_created' => now()->toISOString(),
            'id' => '123456789',
            'live_mode' => false,
            'type' => 'payment',
            'user_id' => 199806965
        ];
        
        $this->info('Testando webhook diretamente...');
        
        try {
            // Criar request simulado
            $request = new \Illuminate\Http\Request();
            $request->merge($webhookData);
            
            // Chamar controller diretamente
            $controller = new WebhookController();
            $response = $controller->mercadopago($request);
            
            $this->info('✅ Webhook processado diretamente!');
            $this->info('Resposta: ' . $response->getContent());
            
        } catch (\Exception $e) {
            $this->error('❌ Erro no teste direto: ' . $e->getMessage());
            $this->error('Trace: ' . $e->getTraceAsString());
        }
    }
} 