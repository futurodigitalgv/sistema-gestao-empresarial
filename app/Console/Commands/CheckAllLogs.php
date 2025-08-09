<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckAllLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'logs:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verifica todos os logs de debug';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('=== Verificação de Todos os Logs ===');
        $this->newLine();

        // Verificar log de sessão
        $sessionLogFile = storage_path('logs/session-debug.log');
        if (file_exists($sessionLogFile)) {
            $this->info('📋 Log de Sessão:');
            $this->info('Arquivo: ' . $sessionLogFile);
            $content = file_get_contents($sessionLogFile);
            if (!empty($content)) {
                $this->line($content);
            } else {
                $this->warn('Arquivo vazio');
            }
        } else {
            $this->warn('❌ Arquivo de log de sessão não encontrado');
        }

        $this->newLine();

        // Verificar log de CSRF
        $csrfLogFile = storage_path('logs/csrf-debug.log');
        if (file_exists($csrfLogFile)) {
            $this->info('🔐 Log de CSRF:');
            $this->info('Arquivo: ' . $csrfLogFile);
            $content = file_get_contents($csrfLogFile);
            if (!empty($content)) {
                $this->line($content);
            } else {
                $this->warn('Arquivo vazio');
            }
        } else {
            $this->warn('❌ Arquivo de log de CSRF não encontrado');
        }

        $this->newLine();

        // Verificar log de erro CSRF
        $csrfErrorLogFile = storage_path('logs/csrf-error.log');
        if (file_exists($csrfErrorLogFile)) {
            $this->info('🚨 Log de Erro CSRF:');
            $this->info('Arquivo: ' . $csrfErrorLogFile);
            $content = file_get_contents($csrfErrorLogFile);
            if (!empty($content)) {
                $this->line($content);
            } else {
                $this->warn('Arquivo vazio');
            }
        } else {
            $this->info('✅ Arquivo de erro CSRF não encontrado - nenhum erro 419 registrado');
        }

        return 0;
    }
} 