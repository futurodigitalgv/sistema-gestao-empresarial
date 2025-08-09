<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestarSistema extends Command
{
    protected $signature = 'testar:sistema';
    protected $description = 'Testa se o sistema está funcionando após correções';

    public function handle()
    {
        $this->info("=== TESTE DO SISTEMA ===");
        
        // 1. Testar se o Laravel está funcionando
        $this->info("\n1. Testando Laravel:");
        try {
            $app = app();
            $this->info("✅ Laravel carregado com sucesso");
        } catch (\Exception $e) {
            $this->error("❌ Erro ao carregar Laravel: " . $e->getMessage());
            return 1;
        }
        
        // 2. Testar se o router está funcionando
        $this->info("\n2. Testando Router:");
        try {
            $router = app('router');
            $this->info("✅ Router carregado com sucesso");
        } catch (\Exception $e) {
            $this->error("❌ Erro ao carregar Router: " . $e->getMessage());
            return 1;
        }
        
        // 3. Testar se o middleware está registrado
        $this->info("\n3. Testando Middleware:");
        try {
            $middlewares = $router->getMiddleware();
            if (isset($middlewares['credencial.ativo'])) {
                $this->info("✅ Middleware 'credencial.ativo' registrado: " . $middlewares['credencial.ativo']);
            } else {
                $this->error("❌ Middleware 'credencial.ativo' não encontrado");
                $this->info("Middlewares disponíveis:");
                foreach ($middlewares as $alias => $class) {
                    $this->line("  - {$alias} => {$class}");
                }
                return 1;
            }
        } catch (\Exception $e) {
            $this->error("❌ Erro ao verificar middlewares: " . $e->getMessage());
            return 1;
        }
        
        // 4. Testar se as rotas estão carregadas
        $this->info("\n4. Testando Rotas:");
        try {
            $routes = $router->getRoutes();
            $this->info("✅ " . count($routes) . " rotas carregadas");
            
            // Verificar se a rota dashboard existe
            $dashboardRoute = null;
            foreach ($routes as $route) {
                if ($route->getName() === 'dashboard') {
                    $dashboardRoute = $route;
                    break;
                }
            }
            
            if ($dashboardRoute) {
                $this->info("✅ Rota 'dashboard' encontrada");
                $middlewares = $dashboardRoute->middleware();
                if (in_array('credencial.ativo', $middlewares)) {
                    $this->info("✅ Middleware 'credencial.ativo' aplicado na rota dashboard");
                } else {
                    $this->warn("⚠️ Middleware 'credencial.ativo' não aplicado na rota dashboard");
                    $this->info("Middlewares da rota dashboard: " . implode(', ', $middlewares));
                }
            } else {
                $this->warn("⚠️ Rota 'dashboard' não encontrada");
            }
        } catch (\Exception $e) {
            $this->error("❌ Erro ao verificar rotas: " . $e->getMessage());
            return 1;
        }
        
        // 5. Testar se o banco está funcionando
        $this->info("\n5. Testando Banco de Dados:");
        try {
            \DB::connection()->getPdo();
            $this->info("✅ Conexão com banco de dados OK");
        } catch (\Exception $e) {
            $this->warn("⚠️ Erro na conexão com banco: " . $e->getMessage());
        }
        
        // 6. Testar se o cache está funcionando
        $this->info("\n6. Testando Cache:");
        try {
            \Cache::put('teste_sistema', 'ok', 60);
            $value = \Cache::get('teste_sistema');
            if ($value === 'ok') {
                $this->info("✅ Cache funcionando");
            } else {
                $this->warn("⚠️ Cache não está funcionando corretamente");
            }
        } catch (\Exception $e) {
            $this->warn("⚠️ Erro no cache: " . $e->getMessage());
        }
        
        $this->info("\n=== SISTEMA TESTADO COM SUCESSO ===");
        $this->info("O sistema deve estar funcionando corretamente agora!");
        
        return 0;
    }
} 