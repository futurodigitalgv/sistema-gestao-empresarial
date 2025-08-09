<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckSessionDebug extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'session:debug';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verifica os logs de debug da sessão';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $sessionLogFile = storage_path('logs/session-debug.log');
        $csrfLogFile = storage_path('logs/csrf-debug.log');

        $this->info('=== Verificação de Logs de Sessão ===');
        $this->newLine();

        // Verificar log de sessão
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
            $this->warn('❌ Arquivo de log de sessão não encontrado: ' . $sessionLogFile);
        }

        $this->newLine();

        // Verificar log de CSRF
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
            $this->warn('❌ Arquivo de log de CSRF não encontrado: ' . $csrfLogFile);
        }

        return 0;
    }
} 