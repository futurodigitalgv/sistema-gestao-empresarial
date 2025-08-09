<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class LimparCacheWebhook extends Command
{
    protected $signature = 'limpar:cache-webhook';
    protected $description = 'Limpa cache e verifica configurações do webhook';

    public function handle()
    {
        $this->info('=== LIMPANDO CACHE E VERIFICANDO WEBHOOK ===');
        
        try {
            // Limpar todos os caches
            $this->info('🗑️  Limpando cache de rotas...');
            Artisan::call('route:clear');
            $this->info('   ✅ Cache de rotas limpo');
            
            $this->info('🗑️  Limpando cache de configuração...');
            Artisan::call('config:clear');
            $this->info('   ✅ Cache de configuração limpo');
            
            $this->info('🗑️  Limpando cache de aplicação...');
            Artisan::call('cache:clear');
            $this->info('   ✅ Cache de aplicação limpo');
            
            $this->info('🗑️  Limpando cache de views...');
            Artisan::call('view:clear');
            $this->info('   ✅ Cache de views limpo');
            
            // Verificar rotas
            $this->info('🛣️  Verificando rotas do webhook...');
            $routes = \Route::getRoutes();
            $webhookRoutes = [];
            
            foreach ($routes as $route) {
                if (str_contains($route->uri(), 'webhook')) {
                    $methods = $route->methods();
                    $method = !empty($methods) ? $methods[0] : 'ANY';
                    $webhookRoutes[] = $method . ' ' . $route->uri() . ' -> ' . $route->getActionName();
                }
            }
            
            if (empty($webhookRoutes)) {
                $this->error('   ❌ Nenhuma rota de webhook encontrada!');
            } else {
                $this->info('   ✅ Rotas de webhook encontradas:');
                foreach ($webhookRoutes as $route) {
                    $this->info("      " . $route);
                }
            }
            
            // Verificar middleware
            $this->info('🔧 Verificando middleware CSRF...');
            $csrfMiddleware = app(\App\Http\Middleware\VerifyCsrfToken::class);
            $excludedPaths = $csrfMiddleware->except;
            
            $this->info('   Exceções CSRF configuradas:');
            foreach ($excludedPaths as $path) {
                $this->info("      " . $path);
            }
            
            // Verificar se api/webhook/* está na lista
            if (in_array('api/webhook/*', $excludedPaths)) {
                $this->info('   ✅ api/webhook/* está na lista de exceções');
            } else {
                $this->error('   ❌ api/webhook/* NÃO está na lista de exceções');
            }
            
            $this->info('✅ Limpeza e verificação concluídas!');
            
        } catch (\Exception $e) {
            $this->error('❌ Erro durante a limpeza: ' . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
} 