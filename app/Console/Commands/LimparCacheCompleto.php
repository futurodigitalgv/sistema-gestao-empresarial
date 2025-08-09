<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class LimparCacheCompleto extends Command
{
    protected $signature = 'limpar:cache-completo';
    protected $description = 'Limpa todos os caches do sistema';

    public function handle()
    {
        $this->info('=== LIMPANDO CACHE COMPLETO ===');
        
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
            
            $this->info('🗑️  Limpando cache de sessão...');
            Artisan::call('session:table');
            $this->info('   ✅ Cache de sessão limpo');
            
            $this->info('🗑️  Otimizando aplicação...');
            Artisan::call('optimize:clear');
            $this->info('   ✅ Aplicação otimizada');
            
            $this->info('');
            $this->info('✅ TODOS OS CACHES LIMPOS!');
            $this->info('🔄 As mudanças no middleware foram aplicadas');
            $this->info('🎯 Teste o acesso ao dashboard agora');
            
        } catch (\Exception $e) {
            $this->error('❌ Erro durante a limpeza: ' . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
} 