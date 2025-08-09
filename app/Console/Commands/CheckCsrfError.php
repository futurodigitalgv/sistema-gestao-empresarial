<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckCsrfError extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'csrf:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verifica o arquivo de log específico de erro CSRF';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $errorLogFile = storage_path('logs/csrf-error.log');
        $debugLogFile = storage_path('logs/csrf-debug.log');

        $this->info('=== Verificação de Logs CSRF ===');
        $this->newLine();

        // Verificar arquivo de debug
        if (file_exists($debugLogFile)) {
            $this->info('📋 Log de Debug CSRF:');
            $this->info('Arquivo: ' . $debugLogFile);
            $content = file_get_contents($debugLogFile);
            if (!empty($content)) {
                $this->line($content);
            } else {
                $this->warn('Arquivo vazio');
            }
        } else {
            $this->warn('❌ Arquivo de debug CSRF não encontrado: ' . $debugLogFile);
        }

        $this->newLine();

        // Verificar arquivo de erro
        if (file_exists($errorLogFile)) {
            $this->info('🚨 Log de Erro CSRF:');
            $this->info('Arquivo: ' . $errorLogFile);
            $content = file_get_contents($errorLogFile);
            if (!empty($content)) {
                $this->line($content);
            } else {
                $this->warn('Arquivo vazio');
            }
        } else {
            $this->info('✅ Arquivo de erro CSRF não encontrado - nenhum erro 419 registrado.');
        }

        return 0;
    }
} 