<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\MercadoPagoService;

class TestMercadoPago extends Command
{
    protected $signature = 'test:mercadopago';
    protected $description = 'Testa a configuração do Mercado Pago';

    public function handle()
    {
        $this->info("=== TESTE DE CONFIGURAÇÃO MERCADO PAGO ===");
        
        try {
            // Verificar configurações
            $accessToken = config('mercadopago.access_token');
            $publicKey = config('mercadopago.public_key');
            $environment = config('mercadopago.environment');
            
            $this->info("1. Verificando configurações:");
            $this->info("   Access Token: " . (!empty($accessToken) ? '✅ Configurado (' . strlen($accessToken) . ' chars)' : '❌ Não configurado'));
            $this->info("   Public Key: " . (!empty($publicKey) ? '✅ Configurado (' . strlen($publicKey) . ' chars)' : '❌ Não configurado'));
            $this->info("   Environment: " . $environment);
            
            if (empty($accessToken) || empty($publicKey)) {
                $this->error("❌ Configurações incompletas!");
                $this->info("Configure no .env:");
                $this->info("   MP_ACCESS_TOKEN=seu_access_token");
                $this->info("   MP_PUBLIC_KEY=sua_public_key");
                $this->info("   MP_ENVIRONMENT=sandbox");
                return 1;
            }
            
            // Testar criação de preferência
            $this->info("\n2. Testando criação de preferência:");
            
            $mpService = new MercadoPagoService();
            
            // Criar credencial de teste
            $credencial = new \App\Models\Credencial();
            $credencial->id = 999;
            $credencial->nome = 'Teste Mercado Pago';
            
            $precos = [
                'teste' => 50, // R$ 0,50
            ];
            
            $this->info("   Tentando criar preferência para plano teste (R$ 0,50)...");
            
            try {
                $preference = $mpService->createPreference('teste', $credencial, $precos);
                
                $this->info("✅ Preferência criada com sucesso!");
                $this->info("   Preference ID: " . $preference->id);
                $this->info("   Init Point: " . $preference->init_point);
                $this->info("   Sandbox Init Point: " . $preference->sandbox_init_point);
                
            } catch (\Exception $e) {
                $this->error("❌ Erro ao criar preferência:");
                $this->error("   " . $e->getMessage());
                
                if (method_exists($e, 'getApiResponse')) {
                    $apiResponse = $e->getApiResponse();
                    $this->error("   Resposta da API: " . json_encode($apiResponse));
                }
                
                return 1;
            }
            
            $this->info("\n3. Verificando URLs:");
            $this->info("   Success URL: " . route('credenciais.checkout.success', 999));
            $this->info("   Failure URL: " . route('credenciais.renovar', 999));
            $this->info("   Webhook URL: " . route('webhook.mercadopago'));
            
            $this->info("\n✅ Configuração do Mercado Pago está funcionando!");
            
        } catch (\Exception $e) {
            $this->error("❌ Erro no teste: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
} 