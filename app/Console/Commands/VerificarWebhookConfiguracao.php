<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Credencial;

class VerificarWebhookConfiguracao extends Command
{
    protected $signature = 'verificar:webhook-configuracao {credencial_id}';
    protected $description = 'Verifica a configuração do webhook para uma credencial';

    public function handle()
    {
        $credencialId = $this->argument('credencial_id');
        
        $this->info('=== VERIFICANDO CONFIGURAÇÃO DO WEBHOOK ===');
        
        $credencial = Credencial::find($credencialId);
        if (!$credencial) {
            $this->error("❌ Credencial {$credencialId} não encontrada!");
            return 1;
        }
        
        $this->info("📋 Credencial: {$credencial->nome} (ID: {$credencial->id})");
        
        // Verificar URLs do webhook
        $this->info('🔗 URLs do Webhook:');
        $this->info("   URL Principal: " . url('/webhook/mercadopago'));
        $this->info("   URL API: " . url('/api/webhook/mercadopago'));
        $this->info("   URL Configurada no Service: https://minhagestaopro.com/api/webhook/mercadopago");
        
        // Verificar se as rotas estão registradas
        $this->info('🛣️  Rotas do Webhook:');
        $routes = \Route::getRoutes();
        $webhookRoutes = [];
        foreach ($routes as $route) {
            if (str_contains($route->uri(), 'webhook')) {
                $webhookRoutes[] = $route->methods()[0] . ' ' . $route->uri() . ' -> ' . $route->getActionName();
            }
        }
        
        if (empty($webhookRoutes)) {
            $this->error('   Nenhuma rota de webhook encontrada!');
        } else {
            foreach ($webhookRoutes as $route) {
                $this->info("   " . $route);
            }
        }
        
        // Verificar logs
        $this->info('📝 Logs:');
        $webhookLog = storage_path('logs/webhook-mercadopago.log');
        $this->info("   Log do Webhook: " . (file_exists($webhookLog) ? 'Existe' : 'Não existe'));
        
        if (file_exists($webhookLog)) {
            $this->info("   Tamanho: " . filesize($webhookLog) . " bytes");
            $this->info("   Última modificação: " . date('Y-m-d H:i:s', filemtime($webhookLog)));
            
            // Mostrar últimas entradas
            $this->info("   Últimas entradas:");
            $lines = file($webhookLog);
            $lastLines = array_slice($lines, -10);
            foreach ($lastLines as $line) {
                $this->line("     " . trim($line));
            }
        }
        
        // Verificar configuração do Mercado Pago
        $this->info('📋 Configurações do Mercado Pago:');
        $this->info("   Ambiente: " . config('mercadopago.environment'));
        $this->info("   Public Key: " . (config('mercadopago.public_key') ? 'Configurado' : 'Não configurado'));
        $this->info("   Access Token: " . (config('mercadopago.access_token') ? 'Configurado' : 'Não configurado'));
        
        // Verificar se há problemas conhecidos
        $this->info('⚠️  Problemas Conhecidos:');
        $this->info("   1. Mercado Pago não envia webhooks para pagamentos de teste");
        $this->info("   2. Webhook pode estar sendo bloqueado por firewall");
        $this->info("   3. URL do webhook pode estar incorreta no painel do Mercado Pago");
        
        return 0;
    }
} 