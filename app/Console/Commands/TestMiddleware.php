<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Foundation\Application;

class TestMiddleware extends Command
{
    protected $signature = 'test:middleware';
    protected $description = 'Testa se os middlewares estão registrados corretamente';

    public function handle()
    {
        $this->info("=== TESTE DE MIDDLEWARES ===");
        
        $app = app();
        
        // Verificar se o middleware está registrado
        $this->info("\n1. Verificando middleware 'credencial.ativo':");
        
        try {
            $middleware = $app->make('router')->getMiddleware()['credencial.ativo'] ?? null;
            if ($middleware) {
                $this->info("✅ Middleware 'credencial.ativo' encontrado: " . $middleware);
            } else {
                $this->error("❌ Middleware 'credencial.ativo' não encontrado");
            }
        } catch (\Exception $e) {
            $this->error("❌ Erro ao verificar middleware: " . $e->getMessage());
        }
        
        // Verificar se a classe existe
        $this->info("\n2. Verificando se a classe CredencialAtivaMiddleware existe:");
        if (class_exists('\App\Http\Middleware\CredencialAtivaMiddleware')) {
            $this->info("✅ Classe CredencialAtivaMiddleware existe");
        } else {
            $this->error("❌ Classe CredencialAtivaMiddleware não existe");
        }
        
        // Verificar rotas que usam o middleware
        $this->info("\n3. Verificando rotas que usam o middleware 'credencial.ativo':");
        $routes = $app->make('router')->getRoutes();
        $foundRoutes = [];
        
        foreach ($routes as $route) {
            $middlewares = $route->middleware();
            if (in_array('credencial.ativo', $middlewares)) {
                $foundRoutes[] = [
                    'uri' => $route->uri(),
                    'methods' => $route->methods(),
                    'name' => $route->getName()
                ];
            }
        }
        
        if (empty($foundRoutes)) {
            $this->warn("⚠️ Nenhuma rota encontrada usando o middleware 'credencial.ativo'");
        } else {
            $this->info("✅ Rotas encontradas usando o middleware 'credencial.ativo':");
            foreach ($foundRoutes as $route) {
                $this->line("   - " . implode('|', $route['methods']) . " " . $route['uri'] . " (" . ($route['name'] ?? 'sem nome') . ")");
            }
        }
        
        // Verificar configuração do bootstrap/app.php
        $this->info("\n4. Verificando configuração do bootstrap/app.php:");
        $bootstrapAppPath = base_path('bootstrap/app.php');
        if (file_exists($bootstrapAppPath)) {
            $content = file_get_contents($bootstrapAppPath);
            if (strpos($content, 'credencial.ativo') !== false) {
                $this->info("✅ Middleware 'credencial.ativo' encontrado no bootstrap/app.php");
            } else {
                $this->error("❌ Middleware 'credencial.ativo' não encontrado no bootstrap/app.php");
            }
        } else {
            $this->error("❌ Arquivo bootstrap/app.php não encontrado");
        }
        
        $this->info("\n=== FIM DO TESTE ===");
        
        return 0;
    }
} 