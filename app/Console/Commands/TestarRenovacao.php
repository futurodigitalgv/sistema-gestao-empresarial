<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\MercadoPagoService;

class TestarRenovacao extends Command
{
    protected $signature = 'testar:renovacao {credencial_id} {plano}';
    protected $description = 'Testa o fluxo de renovação especificamente';

    public function handle()
    {
        $credencialId = $this->argument('credencial_id');
        $plano = $this->argument('plano');
        
        $this->info("=== TESTE DE RENOVAÇÃO ESPECÍFICO ===");
        $this->info("Credencial ID: {$credencialId}");
        $this->info("Plano: {$plano}");
        
        try {
            // Simular credencial
            $credencial = new \App\Models\Credencial();
            $credencial->id = $credencialId;
            $credencial->nome = 'Teste Renovação';
            $credencial->credencial = 'Teste10';
            
            $precos = [
                'mensal' => 5000,      // R$ 50,00
                'semestral' => 27000,  // R$ 270,00
                'anual' => 48000,      // R$ 480,00
                'teste' => 50,         // R$ 0,50
            ];
            
            $this->info("\n1. Verificando configurações:");
            $this->info("   APP_ENV: " . config('app.env'));
            $this->info("   APP_DEBUG: " . (config('app.debug') ? 'true' : 'false'));
            $this->info("   MP_ACCESS_TOKEN: " . (!empty(config('mercadopago.access_token')) ? 'Configurado' : 'Não configurado'));
            $this->info("   MP_PUBLIC_KEY: " . (!empty(config('mercadopago.public_key')) ? 'Configurado' : 'Não configurado'));
            
            $this->info("\n2. Testando criação de preferência:");
            $mpService = new MercadoPagoService();
            
            try {
                $preference = $mpService->createPreference($plano, $credencial, $precos);
                
                $this->info("✅ Preferência criada com sucesso!");
                $this->info("   Preference ID: " . $preference->id);
                $this->info("   Init Point: " . $preference->init_point);
                $this->info("   Sandbox Init Point: " . $preference->sandbox_init_point);
                
                $this->info("\n3. URLs geradas:");
                $this->info("   Success: " . url('/credenciais/' . $credencialId . '/checkout/sucesso'));
                $this->info("   Failure: " . url('/credenciais/' . $credencialId . '/renovar'));
                $this->info("   Webhook: " . url('/webhook/mercadopago'));
                
                $this->info("\n4. Fluxo esperado:");
                $this->info("   ✅ Clica no plano → Vai para Mercado Pago");
                $this->info("   ✅ Após pagamento → Webhook ativa credencial");
                $this->info("   ✅ Data de expiração → Atualizada corretamente");
                
            } catch (\Exception $e) {
                $this->error("❌ Erro ao criar preferência:");
                $this->error("   " . $e->getMessage());
                
                if (method_exists($e, 'getApiResponse')) {
                    $apiResponse = $e->getApiResponse();
                    $this->error("   Resposta da API: " . json_encode($apiResponse));
                }
                
                return 1;
            }
            
        } catch (\Exception $e) {
            $this->error("❌ Erro no teste: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
} 