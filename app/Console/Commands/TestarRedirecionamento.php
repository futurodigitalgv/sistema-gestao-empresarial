<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Credencial;
use Illuminate\Support\Facades\Log;

class TestarRedirecionamento extends Command
{
    protected $signature = 'testar:redirecionamento {credencial_id}';
    protected $description = 'Testa o redirecionamento automático após pagamento';

    public function handle()
    {
        $credencialId = $this->argument('credencial_id');
        
        $this->info('=== TESTANDO REDIRECIONAMENTO AUTOMÁTICO ===');
        
        $credencial = Credencial::find($credencialId);
        if (!$credencial) {
            $this->error("❌ Credencial {$credencialId} não encontrada!");
            return 1;
        }
        
        $this->info("📋 Credencial: {$credencial->nome} (ID: {$credencial->id})");
        $this->info("   Status atual: " . ($credencial->ativo ? 'Ativo' : 'Inativo'));
        $this->info("   Plano atual: {$credencial->plano}");
        $this->info("   Data expiração: {$credencial->data_expiracao}");
        
        // URLs de redirecionamento
        $urlSucesso = "https://minhagestaopro.com/credenciais/{$credencial->id}/sucesso";
        $urlRenovar = "https://minhagestaopro.com/credenciais/{$credencial->id}/renovar";
        
        $this->info("\n🔗 URLs de Redirecionamento:");
        $this->info("   ✅ Sucesso: {$urlSucesso}");
        $this->info("   ❌ Falha: {$urlRenovar}");
        $this->info("   ⏳ Pendente: {$urlRenovar}");
        
        // Testar se as URLs estão acessíveis
        $this->info("\n🔍 Testando acessibilidade das URLs...");
        
        $this->testarUrl($urlSucesso, 'Sucesso');
        $this->testarUrl($urlRenovar, 'Renovar');
        
        // Verificar configuração do Mercado Pago
        $this->info("\n⚙️  Configuração do Mercado Pago:");
        $this->info("   Access Token: " . (!empty(config('mercadopago.access_token')) ? '✅ Configurado' : '❌ Não configurado'));
        $this->info("   Public Key: " . (!empty(config('mercadopago.public_key')) ? '✅ Configurado' : '❌ Não configurado'));
        $this->info("   Environment: " . config('mercadopago.environment', 'Não configurado'));
        
        // Verificar webhook
        $this->info("\n🔗 Webhook do Mercado Pago:");
        $webhookUrl = "https://minhagestaopro.com/webhook-mercadopago.php";
        $this->info("   URL: {$webhookUrl}");
        $this->testarUrl($webhookUrl, 'Webhook');
        
        $this->info("\n✅ Teste de redirecionamento concluído!");
        $this->info("💡 Dica: Se o redirecionamento não funcionar automaticamente,");
        $this->info("   use o comando: php artisan verificar:mercadopago {$credencialId}");
        
        return 0;
    }
    
    private function testarUrl($url, $nome)
    {
        if ($nome === 'Webhook') {
            // Para webhook, testar com POST
            $context = stream_context_create([
                'http' => [
                    'method' => 'POST',
                    'header' => 'Content-Type: application/json',
                    'content' => json_encode(['test' => 'webhook']),
                    'timeout' => 10,
                    'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
                ]
            ]);
        } else {
            // Para outras URLs, testar com GET
            $context = stream_context_create([
                'http' => [
                    'method' => 'GET',
                    'timeout' => 10,
                    'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
                ]
            ]);
        }
        
        $result = @file_get_contents($url, false, $context);
        
        if ($result !== false) {
            $this->info("   ✅ {$nome}: Acessível");
        } else {
            $this->error("   ❌ {$nome}: Não acessível");
        }
    }
} 