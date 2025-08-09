<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Config;

class CheckSessionStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'session:check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verifica o status da sessão e configurações CSRF';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('=== Verificação de Sessão e CSRF ===');
        
        // Configurações de sessão
        $this->info("\n📋 Configurações de Sessão:");
        $this->table(
            ['Configuração', 'Valor'],
            [
                ['Driver', Config::get('session.driver')],
                ['Lifetime', Config::get('session.lifetime') . ' minutos'],
                ['Encrypt', Config::get('session.encrypt') ? 'Sim' : 'Não'],
                ['Files Path', Config::get('session.files')],
                ['Table', Config::get('session.table')],
                ['Connection', Config::get('session.connection') ?: 'default'],
                ['Domain', Config::get('session.domain') ?: 'null'],
                ['Secure', Config::get('session.secure') ? 'Sim' : 'Não'],
                ['HTTP Only', Config::get('session.http_only') ? 'Sim' : 'Não'],
                ['Same Site', Config::get('session.same_site') ?: 'lax'],
            ]
        );

        // Status da sessão atual
        $this->info("\n🔍 Status da Sessão Atual:");
        $sessionId = Session::getId();
        $sessionToken = Session::token();
        
        $this->table(
            ['Item', 'Valor'],
            [
                ['Session ID', $sessionId],
                ['Session Token', $sessionToken],
                ['Token Length', strlen($sessionToken)],
                ['Session Started', Session::isStarted() ? 'Sim' : 'Não'],
                ['Session Data Count', count(Session::all())],
            ]
        );

        // Verificar se a pasta de sessões existe
        $filesPath = Config::get('session.files');
        $this->info("\n📁 Verificação de Arquivos:");
        $this->table(
            ['Item', 'Status'],
            [
                ['Pasta de sessões existe', is_dir($filesPath) ? '✅ Sim' : '❌ Não'],
                ['Pasta é gravável', is_writable($filesPath) ? '✅ Sim' : '❌ Não'],
                ['Arquivos de sessão', is_dir($filesPath) ? count(glob($filesPath . '/*')) . ' arquivos' : 'N/A'],
            ]
        );

        // Teste de geração de token
        $this->info("\n🔐 Teste de Token CSRF:");
        $newToken = Session::token();
        $this->table(
            ['Item', 'Valor'],
            [
                ['Token Gerado', $newToken],
                ['Token Válido', !empty($newToken) ? '✅ Sim' : '❌ Não'],
                ['Token Único', $newToken !== $sessionToken ? '✅ Sim' : '❌ Não'],
            ]
        );

        $this->info("\n✅ Verificação concluída!");
        
        return 0;
    }
} 