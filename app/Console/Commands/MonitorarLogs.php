<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class MonitorarLogs extends Command
{
    protected $signature = 'monitorar:logs {--lines=20}';
    protected $description = 'Monitora os logs do sistema em tempo real';

    public function handle()
    {
        $lines = $this->option('lines');
        $logFile = storage_path('logs/laravel.log');
        
        $this->info("=== MONITORANDO LOGS ===");
        $this->info("Arquivo: {$logFile}");
        $this->info("Últimas {$lines} linhas:");
        $this->info("Pressione Ctrl+C para sair");
        $this->info("");
        
        if (!file_exists($logFile)) {
            $this->error("Arquivo de log não encontrado!");
            return 1;
        }
        
        // Ler as últimas linhas do arquivo
        $content = file_get_contents($logFile);
        $lines_array = explode("\n", $content);
        $last_lines = array_slice($lines_array, -$lines);
        
        foreach ($last_lines as $line) {
            if (trim($line) !== '') {
                $this->line($line);
            }
        }
        
        $this->info("");
        $this->info("=== FIM DOS LOGS ===");
        
        return 0;
    }
} 