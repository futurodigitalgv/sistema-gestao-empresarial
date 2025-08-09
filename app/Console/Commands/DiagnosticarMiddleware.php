<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class DiagnosticarMiddleware extends Command
{
    protected $signature = 'diagnosticar:middleware';
    protected $description = 'Diagnostica problemas com middlewares';

    public function handle()
    {
        $this->info("=== DIAGNÓSTICO DE MIDDLEWARE ===");
        
        // 1. Verificar se a classe existe
        $this->info("\n1. Verificando se a classe CredencialAtivaMiddleware existe:");
        if (class_exists('\App\Http\Middleware\CredencialAtivaMiddleware')) {
            $this->info("✅ Classe existe");
        } else {
            $this->error("❌ Classe não existe");
            return 1;
        }
        
        // 2. Verificar se o arquivo existe
        $this->info("\n2. Verificando se o arquivo existe:");
        $filePath = app_path('Http/Middleware/CredencialAtivaMiddleware.php');
        if (file_exists($filePath)) {
            $this->info("✅ Arquivo existe: " . $filePath);
        } else {
            $this->error("❌ Arquivo não existe: " . $filePath);
            return 1;
        }
        
        // 3. Verificar configuração do bootstrap/app.php
        $this->info("\n3. Verificando bootstrap/app.php:");
        $bootstrapPath = base_path('bootstrap/app.php');
        if (file_exists($bootstrapPath)) {
            $content = file_get_contents($bootstrapPath);
            if (strpos($content, 'credencial.ativo') !== false) {
                $this->info("✅ Middleware 'credencial.ativo' encontrado no bootstrap/app.php");
            } else {
                $this->warn("⚠️ Middleware 'credencial.ativo' NÃO encontrado no bootstrap/app.php");
            }
        } else {
            $this->error("❌ Arquivo bootstrap/app.php não existe");
        }
        
        // 4. Verificar se há algum arquivo de configuração de middleware
        $this->info("\n4. Verificando arquivos de configuração:");
        $kernelPath = app_path('Http/Kernel.php');
        if (file_exists($kernelPath)) {
            $this->info("✅ Kernel.php existe");
            $kernelContent = file_get_contents($kernelPath);
            if (strpos($kernelContent, 'credencial.ativo') !== false) {
                $this->info("✅ Middleware 'credencial.ativo' encontrado no Kernel.php");
            } else {
                $this->warn("⚠️ Middleware 'credencial.ativo' NÃO encontrado no Kernel.php");
            }
        } else {
            $this->warn("⚠️ Kernel.php não existe (normal no Laravel 12)");
        }
        
        // 5. Verificar rotas que usam o middleware
        $this->info("\n5. Verificando rotas que usam o middleware:");
        $routesPath = base_path('routes/web.php');
        if (file_exists($routesPath)) {
            $routesContent = file_get_contents($routesPath);
            $count = substr_count($routesContent, 'credencial.ativo');
            $this->info("✅ Encontradas {$count} referências ao middleware 'credencial.ativo' nas rotas");
        }
        
        // 6. Verificar se o Laravel consegue carregar a classe
        $this->info("\n6. Testando carregamento da classe:");
        try {
            $reflection = new \ReflectionClass('\App\Http\Middleware\CredencialAtivaMiddleware');
            $this->info("✅ Classe pode ser carregada via Reflection");
            
            if ($reflection->isInstantiable()) {
                $this->info("✅ Classe é instanciável");
            } else {
                $this->warn("⚠️ Classe não é instanciável");
            }
        } catch (\Exception $e) {
            $this->error("❌ Erro ao carregar classe: " . $e->getMessage());
        }
        
        $this->info("\n=== FIM DO DIAGNÓSTICO ===");
        
        return 0;
    }
} 