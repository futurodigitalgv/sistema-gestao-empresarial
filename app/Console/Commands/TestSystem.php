<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestSystem extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:system';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Testa se o sistema está funcionando';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('=== Teste do Sistema ===');
        
        // Testar se consegue escrever em arquivo
        $testFile = storage_path('logs/test-system.log');
        $content = "Teste do sistema - " . date('Y-m-d H:i:s') . "\n";
        
        if (file_put_contents($testFile, $content, FILE_APPEND | LOCK_EX)) {
            $this->info('✅ Consegue escrever em arquivo');
        } else {
            $this->error('❌ Não consegue escrever em arquivo');
        }

        // Testar se a pasta de logs existe
        $logsPath = storage_path('logs');
        if (is_dir($logsPath)) {
            $this->info('✅ Pasta de logs existe: ' . $logsPath);
        } else {
            $this->error('❌ Pasta de logs não existe: ' . $logsPath);
        }

        // Testar se a pasta é gravável
        if (is_writable($logsPath)) {
            $this->info('✅ Pasta de logs é gravável');
        } else {
            $this->error('❌ Pasta de logs não é gravável');
        }

        // Testar configuração de sessão
        $this->info('📋 Configuração de Sessão:');
        $this->info('Driver: ' . config('session.driver'));
        $this->info('Lifetime: ' . config('session.lifetime'));
        $this->info('Files Path: ' . config('session.files'));

        return 0;
    }
} 