<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestAllMiddlewares extends Command
{
    protected $signature = 'test:all-middlewares';
    protected $description = 'Testa se todos os middlewares estão funcionando';

    public function handle()
    {
        $this->info("=== TESTE DE TODOS OS MIDDLEWARES ===");
        
        $app = app();
        
        // Lista de middlewares do grupo web
        $webMiddlewares = [
            '\Illuminate\Cookie\Middleware\EncryptCookies::class',
            '\Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class',
            '\App\Http\Middleware\StartSession::class',
            '\Illuminate\View\Middleware\ShareErrorsFromSession::class',
            '\App\Http\Middleware\VerifyCsrfToken::class',
            '\Illuminate\Routing\Middleware\SubstituteBindings::class',
        ];
        
        $this->info("\n1. Verificando middlewares do grupo 'web':");
        
        foreach ($webMiddlewares as $middlewareClass) {
            $this->info("\nVerificando: " . $middlewareClass);
            
            // Remover ::class do final
            $className = str_replace('::class', '', $middlewareClass);
            
            if (class_exists($className)) {
                $this->info("✅ Classe existe: " . $className);
                
                // Verificar se é instanciável
                try {
                    $reflection = new \ReflectionClass($className);
                    if ($reflection->isInstantiable()) {
                        $this->info("✅ Classe é instanciável");
                    } else {
                        $this->warn("⚠️ Classe não é instanciável (pode ser abstrata)");
                    }
                } catch (\Exception $e) {
                    $this->error("❌ Erro ao verificar classe: " . $e->getMessage());
                }
            } else {
                $this->error("❌ Classe não existe: " . $className);
            }
        }
        
        // Verificar se o grupo web está configurado
        $this->info("\n2. Verificando grupo 'web':");
        try {
            $router = $app->make('router');
            $middlewareGroups = $router->getMiddlewareGroups();
            
            if (isset($middlewareGroups['web'])) {
                $this->info("✅ Grupo 'web' encontrado com " . count($middlewareGroups['web']) . " middlewares");
                foreach ($middlewareGroups['web'] as $index => $middleware) {
                    $this->line("   " . ($index + 1) . ". " . $middleware);
                }
            } else {
                $this->error("❌ Grupo 'web' não encontrado");
            }
        } catch (\Exception $e) {
            $this->error("❌ Erro ao verificar grupo 'web': " . $e->getMessage());
        }
        
        // Verificar se o grupo auth está configurado
        $this->info("\n3. Verificando grupo 'auth':");
        try {
            if (isset($middlewareGroups['auth'])) {
                $this->info("✅ Grupo 'auth' encontrado com " . count($middlewareGroups['auth']) . " middlewares");
                foreach ($middlewareGroups['auth'] as $index => $middleware) {
                    $this->line("   " . ($index + 1) . ". " . $middleware);
                }
            } else {
                $this->info("ℹ️ Grupo 'auth' vazio (normal)");
            }
        } catch (\Exception $e) {
            $this->error("❌ Erro ao verificar grupo 'auth': " . $e->getMessage());
        }
        
        $this->info("\n=== FIM DO TESTE ===");
        
        return 0;
    }
} 