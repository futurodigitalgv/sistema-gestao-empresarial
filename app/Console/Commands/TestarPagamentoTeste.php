<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Credencial;
use App\Services\MercadoPagoService;

class TestarPagamentoTeste extends Command
{
    protected $signature = 'testar:pagamento-teste {credencial_id}';
    protected $description = 'Testa pagamento com dados de teste para evitar erro de pagamento próprio';

    public function handle()
    {
        $credencialId = $this->argument('credencial_id');
        
        $this->info('=== TESTANDO PAGAMENTO COM DADOS DE TESTE ===');
        
        $credencial = Credencial::find($credencialId);
        if (!$credencial) {
            $this->error("❌ Credencial {$credencialId} não encontrada!");
            return 1;
        }
        
        $this->info("📋 Credencial: {$credencial->nome} (ID: {$credencial->id})");
        
        // Definir preços dos planos
        $precos = [
            'mensal' => 2990,      // R$ 29,90 em centavos
            'semestral' => 14990,  // R$ 149,90 em centavos
            'anual' => 29990,      // R$ 299,90 em centavos
            'teste' => 50          // R$ 0,50 em centavos
        ];
        
        try {
            $this->info('🔄 Criando preferência de teste...');
            
            $mpService = new MercadoPagoService();
            $preference = $mpService->createPreference('teste', $credencial, $precos);
            
            if ($preference && isset($preference->init_point)) {
                $this->info('✅ Preferência criada com sucesso!');
                $this->info("   ID: {$preference->id}");
                $this->info("   URL: {$preference->init_point}");
                
                $this->info('');
                $this->info('🎯 INSTRUÇÕES PARA TESTE:');
                $this->info("   1. Acesse a URL acima");
                $this->info("   2. Use um email DIFERENTE da sua conta Mercado Pago");
                $this->info("   3. Exemplo: teste@exemplo.com");
                $this->info("   4. Complete o pagamento");
                $this->info("   5. Será redirecionado para: https://minhagestaopro.com/credenciais/{$credencialId}/sucesso");
                
                $this->info('');
                $this->info('⚠️  IMPORTANTE:');
                $this->info("   • NÃO use o email da sua conta Mercado Pago");
                $this->info("   • Use qualquer email fictício");
                $this->info("   • O erro 'pagar para você mesmo' acontece quando os emails são iguais");
                
            } else {
                $this->error('❌ Erro ao criar preferência');
                $this->error('   Resposta: ' . json_encode($preference));
            }
            
        } catch (\Exception $e) {
            $this->error('❌ Erro no teste: ' . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
} 