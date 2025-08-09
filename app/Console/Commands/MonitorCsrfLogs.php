<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class MonitorCsrfLogs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'logs:csrf {--lines=50 : Número de linhas para mostrar}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Monitora logs de CSRF em tempo real';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $logFile = storage_path('logs/laravel.log');
        $lines = $this->option('lines');

        if (!file_exists($logFile)) {
            $this->error('Arquivo de log não encontrado: ' . $logFile);
            return 1;
        }

        $this->info('=== Monitorando Logs de CSRF ===');
        $this->info('Arquivo: ' . $logFile);
        $this->info('Mostrando as últimas ' . $lines . ' linhas...');
        $this->info('Pressione Ctrl+C para sair');
        $this->newLine();

        // Mostrar as últimas linhas do log
        $command = "tail -n {$lines} " . escapeshellarg($logFile);
        $output = shell_exec($command);
        
        if ($output) {
            // Filtrar apenas linhas relacionadas a CSRF
            $lines = explode("\n", $output);
            foreach ($lines as $line) {
                if (strpos($line, 'CSRF') !== false || strpos($line, '419') !== false || strpos($line, 'login') !== false) {
                    $this->line($line);
                }
            }
        } else {
            $this->warn('Nenhum log encontrado ou arquivo vazio.');
        }

        return 0;
    }
} 