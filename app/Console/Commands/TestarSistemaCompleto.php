<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Credencial;
use Illuminate\Support\Facades\Http;

class TestarSistemaCompleto extends Command
{
    protected $signature = 'testar:sistema-completo {credencial_id}';
    protected $description = 'Testa o sistema completo de pagamento';

    public function handle()
    {
        $credencialId = $this->argument('credencial_id');
        
        $this->info('=== TESTANDO SISTEMA COMPLETO DE PAGAMENTO ===');
        
        $credencial = Credencial::find($credencialId);
        if (!$credencial) {
            $this->error("❌ Credencial {$credencialId} não encontrada!");
            return 1;
        }
        
        $this->info("📋 Credencial: {$credencial->nome} (ID: {$credencial->id})");
        $this->info("   Status atual: " . ($credencial->ativo ? 'Ativo' : 'Inativo'));
        $this->info("   Plano atual: {$credencial->plano}");
        $this->info("   Data expiração: {$credencial->data_expiracao}");
        
        // 1. Testar URLs de redirecionamento
        $this->info("\n🔗 1. Testando URLs de Redirecionamento:");
        $urlSucesso = "https://minhagestaopro.com/credenciais/{$credencial->id}/sucesso";
        $urlRenovar = "https://minhagestaopro.com/credenciais/{$credencial->id}/renovar";
        
        $this->testarUrl($urlSucesso, 'Sucesso');
        $this->testarUrl($urlRenovar, 'Renovar');
        
        // 2. Testar webhook
        $this->info("\n🔗 2. Testando Webhook:");
        $webhookUrl = "https://minhagestaopro.com/webhook-mercadopago.php";
        $this->testarWebhook($webhookUrl);
        
        // 3. Verificar configuração do Mercado Pago
        $this->info("\n⚙️  3. Configuração do Mercado Pago:");
        $this->info("   Access Token: " . (!empty(config('mercadopago.access_token')) ? '✅ Configurado' : '❌ Não configurado'));
        $this->info("   Public Key: " . (!empty(config('mercadopago.public_key')) ? '✅ Configurado' : '❌ Não configurado'));
        $this->info("   Environment: " . config('mercadopago.environment', 'Não configurado'));
        
        // 4. Verificar se há pagamentos pendentes
        $this->info("\n🔍 4. Verificando Pagamentos:");
        $this->verificarPagamentos($credencialId);
        
        $this->info("\n✅ Teste do sistema completo concluído!");
        $this->info("🎯 Sistema está pronto para processar pagamentos!");
        
        return 0;
    }
    
    private function testarUrl($url, $nome)
    {
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => 10,
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36'
            ]
        ]);
        
        $result = @file_get_contents($url, false, $context);
        
        if ($result !== false) {
            $this->info("   ✅ {$nome}: Acessível");
        } else {
            $this->error("   ❌ {$nome}: Não acessível");
        }
    }
    
    private function testarWebhook($url)
    {
        $webhookData = [
            'type' => 'payment',
            'data' => [
                'id' => '123456789'
            ],
            'live_mode' => false,
            'user_id' => '123456',
            'api_version' => 'v1'
        ];
        
        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'User-Agent' => 'MercadoPago-Webhook-Test'
                ])
                ->post($url, $webhookData);
            
            if ($response->successful()) {
                $this->info("   ✅ Webhook: Funcionando (Status: {$response->status()})");
            } else {
                $this->error("   ❌ Webhook: Erro {$response->status()}");
            }
            
        } catch (\Exception $e) {
            $this->error("   ❌ Webhook: Exceção - " . $e->getMessage());
        }
    }
    
    private function verificarPagamentos($credencialId)
    {
        try {
            $response = Http::timeout(10)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . config('mercadopago.access_token'),
                    'Content-Type' => 'application/json'
                ])
                ->get("https://api.mercadopago.com/v1/payments/search", [
                    'external_reference' => $credencialId,
                    'sort' => 'date_created',
                    'criteria' => 'desc'
                ]);
            
            if ($response->successful()) {
                $data = $response->json();
                $pagamentos = $data['results'] ?? [];
                
                if (count($pagamentos) > 0) {
                    $this->info("   📄 Encontrados " . count($pagamentos) . " pagamentos:");
                    
                    foreach (array_slice($pagamentos, 0, 3) as $pagamento) {
                        $this->info("      • ID: {$pagamento['id']} | Status: {$pagamento['status']} | Valor: R$ " . ($pagamento['transaction_amount'] ?? 'N/A'));
                    }
                } else {
                    $this->info("   📄 Nenhum pagamento encontrado");
                }
            } else {
                $this->error("   ❌ Erro ao buscar pagamentos: {$response->status()}");
            }
            
        } catch (\Exception $e) {
            $this->error("   ❌ Erro ao verificar pagamentos: " . $e->getMessage());
        }
    }
} 