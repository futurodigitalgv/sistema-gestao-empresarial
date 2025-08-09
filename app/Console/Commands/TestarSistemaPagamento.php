<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Credencial;
use App\Services\MercadoPagoService;

class TestarSistemaPagamento extends Command
{
    protected $signature = 'testar:sistema-pagamento {credencial_id}';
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
        $this->info("   Data expiração: {$credencial->data_expiracao}");
        $this->info("   Plano: {$credencial->plano}");
        
        $this->info('');
        $this->info('🔍 VERIFICANDO CONFIGURAÇÕES:');
        
        // Verificar configurações do Mercado Pago
        $accessToken = config('mercadopago.access_token');
        $publicKey = config('mercadopago.public_key');
        
        $this->info("   Access Token: " . (!empty($accessToken) ? '✅ Configurado' : '❌ Não configurado'));
        $this->info("   Public Key: " . (!empty($publicKey) ? '✅ Configurado' : '❌ Não configurado'));
        $this->info("   Ambiente: " . config('mercadopago.environment'));
        
        $this->info('');
        $this->info('🔗 VERIFICANDO URLs:');
        $this->info("   URL de Sucesso: https://minhagestaopro.com/credenciais/{$credencialId}/sucesso");
        $this->info("   URL de Renovação: https://minhagestaopro.com/credenciais/{$credencialId}/renovar");
        $this->info("   URL do Webhook: https://minhagestaopro.com/api/webhook/mercadopago");
        
        $this->info('');
        $this->info('📝 TESTANDO BUSCA DE PAGAMENTOS:');
        
        try {
            $mpService = new MercadoPagoService();
            $pagamentos = $mpService->getPaymentsByExternalReference($credencialId);
            
            $this->info("   Pagamentos encontrados: " . count($pagamentos));
            
            if (count($pagamentos) > 0) {
                foreach ($pagamentos as $pagamento) {
                    $this->info("   • ID: {$pagamento->id}, Status: {$pagamento->status}, Valor: R$ " . ($pagamento->transaction_amount ?? 'N/A'));
                }
            }
            
        } catch (\Exception $e) {
            $this->error("   ❌ Erro ao buscar pagamentos: " . $e->getMessage());
        }
        
        $this->info('');
        $this->info('🎯 FLUXO DE PAGAMENTO:');
        $this->info("   1. Usuário acessa: https://minhagestaopro.com/credenciais/{$credencialId}/renovar");
        $this->info("   2. Seleciona plano e clica em 'Pagar'");
        $this->info("   3. É redirecionado para Mercado Pago");
        $this->info("   4. Após pagamento, retorna para: https://minhagestaopro.com/credenciais/{$credencialId}/sucesso");
        $this->info("   5. Página de sucesso verifica automaticamente o pagamento");
        $this->info("   6. Se aprovado, credencial é ativada e usuário é redirecionado para dashboard");
        
        $this->info('');
        $this->info('📋 COMANDOS ÚTEIS:');
        $this->info("   • php artisan testar:ativacao-credencial {$credencialId} - Testa ativação manual");
        $this->info("   • php artisan testar:middleware-credencial {$credencialId} - Testa middleware");
        $this->info("   • tail -f storage/logs/laravel.log - Monitora logs gerais");
        
        $this->info('');
        $this->info('⚠️  OBSERVAÇÕES IMPORTANTES:');
        $this->info("   • O sistema agora usa verificação automática em vez de webhook");
        $this->info("   • A página de sucesso verifica pagamentos a cada 10 segundos");
        $this->info("   • Se não houver confirmação em 5 minutos, mostra erro");
        $this->info("   • Dados do pagamento são armazenados na sessão");
        
        return 0;
    }
} 