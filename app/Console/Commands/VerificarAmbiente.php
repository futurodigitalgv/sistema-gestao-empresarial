<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class VerificarAmbiente extends Command
{
    protected $signature = 'verificar:ambiente';
    protected $description = 'Verifica o ambiente atual do sistema';

    public function handle()
    {
        $this->info("=== VERIFICAÇÃO DE AMBIENTE ===");
        
        $this->info("1. Configurações do Laravel:");
        $this->info("   APP_ENV: " . config('app.env'));
        $this->info("   APP_DEBUG: " . (config('app.debug') ? 'true' : 'false'));
        $this->info("   APP_URL: " . config('app.url'));
        
        $this->info("\n2. Configurações do Mercado Pago:");
        $this->info("   MP_ACCESS_TOKEN: " . (!empty(config('mercadopago.access_token')) ? 'Configurado (' . strlen(config('mercadopago.access_token')) . ' chars)' : 'Não configurado'));
        $this->info("   MP_PUBLIC_KEY: " . (!empty(config('mercadopago.public_key')) ? 'Configurado (' . strlen(config('mercadopago.public_key')) . ' chars)' : 'Não configurado'));
        $this->info("   MP_ENVIRONMENT: " . config('mercadopago.environment'));
        
        $this->info("\n3. Configurações de Sessão:");
        $this->info("   SESSION_DRIVER: " . config('session.driver'));
        $this->info("   SESSION_LIFETIME: " . config('session.lifetime') . ' minutos');
        
        $this->info("\n4. Configurações de Banco:");
        $this->info("   DB_CONNECTION: " . config('database.default'));
        $this->info("   DB_HOST: " . config('database.connections.mysql.host'));
        $this->info("   DB_DATABASE: " . config('database.connections.mysql.database'));
        
        $this->info("\n5. Verificação de Ambiente:");
        if (config('app.env') === 'local') {
            $this->warn("⚠️ Ambiente detectado como LOCAL");
            $this->info("   - O sistema pode estar em modo de desenvolvimento");
            $this->info("   - Verifique se APP_ENV está configurado corretamente");
        } elseif (config('app.env') === 'production') {
            $this->info("✅ Ambiente detectado como PRODUCTION");
        } else {
            $this->info("ℹ️ Ambiente: " . config('app.env'));
        }
        
        if (config('app.debug')) {
            $this->warn("⚠️ APP_DEBUG está ativado");
            $this->info("   - Em produção, deve estar como false");
        } else {
            $this->info("✅ APP_DEBUG está desativado");
        }
        
        $this->info("\n6. URLs do Sistema:");
        $this->info("   URL Base: " . url('/'));
        $this->info("   Webhook MP: " . url('/webhook/mercadopago'));
        $this->info("   Renovação: " . url('/credenciais/10/renovar'));
        
        return 0;
    }
} 