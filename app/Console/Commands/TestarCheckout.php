<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Credencial;
use App\Services\MercadoPagoService;

class TestarCheckout extends Command
{
    protected $signature = 'testar:checkout {credencial_id} {plano}';
    protected $description = 'Testa o processo de checkout';

    public function handle()
    {
        $credencialId = $this->argument('credencial_id');
        $plano = $this->argument('plano');
        
        $this->info('=== TESTANDO CHECKOUT ===');
        
        $credencial = Credencial::find($credencialId);
        if (!$credencial) {
            $this->error("❌ Credencial {$credencialId} não encontrada!");
            return 1;
        }
        
        $this->info("📋 Credencial: {$credencial->nome} (ID: {$credencial->id})");
        $this->info("   Plano: {$plano}");
        
        // Definir preços dos planos
        $precos = [
            'mensal' => 2990,      // R$ 29,90 em centavos
            'semestral' => 14990,  // R$ 149,90 em centavos
            'anual' => 29990,      // R$ 299,90 em centavos
            'teste' => 50          // R$ 0,50 em centavos
        ];
        
        if (!isset($precos[$plano])) {
            $this->error("❌ Plano '{$plano}' não encontrado!");
            $this->info("   Planos disponíveis: " . implode(', ', array_keys($precos)));
            return 1;
        }
        
        $this->info("   Preço: R$ " . number_format($precos[$plano] / 100, 2, ',', '.'));
        
        try {
            $this->info('🔄 Criando preferência...');
            
            $mpService = new MercadoPagoService();
            $preference = $mpService->createPreference($plano, $credencial, $precos);
            
            if ($preference && isset($preference->init_point)) {
                $this->info('✅ Preferência criada com sucesso!');
                $this->info("   ID: {$preference->id}");
                $this->info("   URL: {$preference->init_point}");
                
                $this->info('');
                $this->info('🎯 PRÓXIMOS PASSOS:');
                $this->info("   1. Acesse a URL acima");
                $this->info("   2. Complete o pagamento");
                $this->info("   3. Será redirecionado para: https://minhagestaopro.com/credenciais/{$credencialId}/sucesso");
                
            } else {
                $this->error('❌ Erro ao criar preferência');
                $this->error('   Resposta: ' . json_encode($preference));
            }
            
        } catch (\Exception $e) {
            $this->error('❌ Erro no checkout: ' . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
} 