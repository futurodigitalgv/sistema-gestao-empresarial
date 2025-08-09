<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class VerificarConfiguracao extends Command
{
    protected $signature = 'verificar:configuracao';
    protected $description = 'Verifica a configuração do ambiente e sugere correções';

    public function handle()
    {
        $this->info('=== VERIFICAÇÃO DE CONFIGURAÇÃO ===');
        
        // Verificar configurações do Mercado Pago
        $this->info('📋 Configurações do Mercado Pago:');
        $this->info("   Ambiente: " . config('mercadopago.environment'));
        $this->info("   Public Key: " . (config('mercadopago.public_key') ? 'Configurado' : 'Não configurado'));
        $this->info("   Access Token: " . (config('mercadopago.access_token') ? 'Configurado' : 'Não configurado'));
        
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
        }
        
        $this->info('');
        $this->info('✅ Verificação concluída!');
        
        return 0;
    }
} 