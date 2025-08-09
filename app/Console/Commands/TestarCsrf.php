<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestarCsrf extends Command
{
    protected $signature = 'testar:csrf';
    protected $description = 'Testa especificamente o problema do CSRF';

    public function handle()
    {
        $this->info("=== TESTE DE CSRF ===");
        
        // 1. Verificar configuração de sessão
        $this->info("\n1. Configuração de Sessão:");
        $this->info("Driver: " . config('session.driver'));
        $this->info("Lifetime: " . config('session.lifetime'));
        $this->info("Files Path: " . config('session.files'));
        $this->info("Files Exists: " . (is_dir(config('session.files')) ? 'Sim' : 'Não'));
        $this->info("Files Writable: " . (is_writable(config('session.files')) ? 'Sim' : 'Não'));
        
        // 2. Verificar se o middleware CSRF está registrado
        $this->info("\n2. Middleware CSRF:");
        try {
            $router = app('router');
            
            // Tentar diferentes métodos para acessar os middlewares
            $this->info("Tentando acessar middlewares...");
            
            // Método 1: getMiddleware()
            try {
                $middlewares = $router->getMiddleware();
                $this->info("✅ getMiddleware() funcionou - " . count($middlewares) . " middlewares");
                
                $csrfFound = false;
                foreach ($middlewares as $alias => $class) {
                    if (strpos($class, 'VerifyCsrfToken') !== false) {
                        $this->info("✅ CSRF Middleware encontrado: {$alias} => {$class}");
                        $csrfFound = true;
                        break;
                    }
                }
                
                if (!$csrfFound) {
                    $this->warn("⚠️ CSRF Middleware não encontrado nos aliases");
                }
            } catch (\Exception $e) {
                $this->warn("⚠️ getMiddleware() falhou: " . $e->getMessage());
            }
            
            // Método 2: getMiddlewareGroups()
            try {
                $middlewareGroups = $router->getMiddlewareGroups();
                $this->info("✅ getMiddlewareGroups() funcionou - " . count($middlewareGroups) . " grupos");
                
                if (isset($middlewareGroups['web'])) {
                    $this->info("✅ Grupo 'web' encontrado com " . count($middlewareGroups['web']) . " middlewares");
                    foreach ($middlewareGroups['web'] as $index => $middleware) {
                        $this->line("   " . ($index + 1) . ". " . $middleware);
                    }
                } else {
                    $this->error("❌ Grupo 'web' não encontrado");
                    $this->info("Grupos disponíveis:");
                    foreach ($middlewareGroups as $group => $middlewares) {
                        $this->line("   - {$group}: " . count($middlewares) . " middlewares");
                    }
                }
            } catch (\Exception $e) {
                $this->warn("⚠️ getMiddlewareGroups() falhou: " . $e->getMessage());
            }
            
            // Método 3: Verificar diretamente no Kernel
            $this->info("\n3. Verificando Kernel diretamente:");
            try {
                $kernel = app(\Illuminate\Contracts\Http\Kernel::class);
                $this->info("✅ Kernel carregado: " . get_class($kernel));
                
                // Tentar acessar propriedades via reflection
                $reflection = new \ReflectionClass($kernel);
                if ($reflection->hasProperty('middlewareGroups')) {
                    $property = $reflection->getProperty('middlewareGroups');
                    $property->setAccessible(true);
                    $groups = $property->getValue($kernel);
                    $this->info("✅ middlewareGroups encontrado via reflection - " . count($groups) . " grupos");
                    
                    if (isset($groups['web'])) {
                        $this->info("✅ Grupo 'web' encontrado via reflection com " . count($groups['web']) . " middlewares");
                    } else {
                        $this->error("❌ Grupo 'web' não encontrado via reflection");
                    }
                } else {
                    $this->warn("⚠️ Propriedade middlewareGroups não encontrada no Kernel");
                }
            } catch (\Exception $e) {
                $this->warn("⚠️ Erro ao verificar Kernel: " . $e->getMessage());
            }
            
        } catch (\Exception $e) {
            $this->error("❌ Erro ao verificar middlewares: " . $e->getMessage());
        }
        
        // 4. Testar se a sessão está funcionando
        $this->info("\n4. Teste de Sessão:");
        try {
            session()->start();
            $this->info("✅ Sessão iniciada");
            $this->info("Session ID: " . session()->getId());
            $this->info("CSRF Token: " . csrf_token());
            
            // Testar se consegue salvar na sessão
            session(['teste' => 'valor']);
            $valor = session('teste');
            if ($valor === 'valor') {
                $this->info("✅ Sessão está funcionando (leitura/escrita)");
            } else {
                $this->warn("⚠️ Problema na sessão (leitura/escrita)");
            }
            
        } catch (\Exception $e) {
            $this->error("❌ Erro na sessão: " . $e->getMessage());
        }
        
        // 5. Verificar se o arquivo de log está sendo criado
        $this->info("\n5. Logs de CSRF:");
        $csrfDebugLog = storage_path('logs/csrf-debug.log');
        $csrfErrorLog = storage_path('logs/csrf-error.log');
        
        $this->info("CSRF Debug Log: " . (file_exists($csrfDebugLog) ? 'Existe' : 'Não existe'));
        $this->info("CSRF Error Log: " . (file_exists($csrfErrorLog) ? 'Existe' : 'Não existe'));
        
        if (file_exists($csrfDebugLog)) {
            $this->info("Tamanho do CSRF Debug Log: " . filesize($csrfDebugLog) . " bytes");
        }
        
        $this->info("\n=== FIM DO TESTE ===");
        
        return 0;
    }
} 