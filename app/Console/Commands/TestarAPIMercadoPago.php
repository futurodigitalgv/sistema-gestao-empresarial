<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\MercadoPagoConfig;
use Illuminate\Support\Facades\Log;

class TestarAPIMercadoPago extends Command
{
    protected $signature = 'testar:api-mercadopago';
    protected $description = 'Testa diretamente a API do Mercado Pago';

    public function handle()
    {
        $this->info("=== TESTE DIRETO DA API DO MERCADO PAGO ===");
        
        // 1. Verificar configurações
        $this->info("\n1. Verificando configurações:");
        $this->info("   MP_PUBLIC_KEY: " . config('mercadopago.public_key'));
        $this->info("   MP_ACCESS_TOKEN: " . (!empty(config('mercadopago.access_token')) ? 'Configurado (' . strlen(config('mercadopago.access_token')) . ' chars)' : 'Não configurado'));
        $this->info("   MP_ENVIRONMENT: " . config('mercadopago.environment'));
        
        // 2. Configurar Mercado Pago
        $this->info("\n2. Configurando Mercado Pago:");
        try {
            MercadoPagoConfig::setAccessToken(config('mercadopago.access_token'));
            $this->info("   ✅ Access Token configurado");
        } catch (\Exception $e) {
            $this->error("   ❌ Erro ao configurar Access Token: " . $e->getMessage());
            return 1;
        }
        
        // 3. Criar cliente
        $this->info("\n3. Criando cliente da API:");
        try {
            $client = new PreferenceClient();
            $this->info("   ✅ Cliente criado");
        } catch (\Exception $e) {
            $this->error("   ❌ Erro ao criar cliente: " . $e->getMessage());
            return 1;
        }
        
        // 4. Dados de teste
        $this->info("\n4. Dados de teste:");
        $testData = [
            "items" => [
                [
                    "id" => "teste_001",
                    "title" => "Teste de API",
                    "quantity" => 1,
                    "unit_price" => 1.00,
                    "currency_id" => "BRL"
                ]
            ],
            "back_urls" => [
                "success" => "https://minhagestaopro.com/teste/sucesso",
                "failure" => "https://minhagestaopro.com/teste/falha",
                "pending" => "https://minhagestaopro.com/teste/pendente"
            ],
            "auto_return" => "approved",
            "external_reference" => "teste_api_001",
            "notification_url" => "https://minhagestaopro.com/webhook/mercadopago",
            "metadata" => [
                "teste" => true,
                "timestamp" => now()->toISOString()
            ]
        ];
        
        $this->info("   Dados que serão enviados:");
        $this->info("   " . json_encode($testData, JSON_PRETTY_PRINT));
        
        // 5. Testar criação de preferência
        $this->info("\n5. Testando criação de preferência:");
        try {
            $preference = $client->create($testData);
            
            $this->info("   ✅ Preferência criada com sucesso!");
            $this->info("   ID da preferência: " . $preference->id);
            $this->info("   URL de pagamento: " . $preference->init_point);
            
        } catch (\Exception $e) {
            $this->error("   ❌ Erro ao criar preferência: " . $e->getMessage());
            
            if ($e instanceof \MercadoPago\Exceptions\MPApiException) {
                $apiResponse = $e->getApiResponse();
                $this->error("   Status Code: " . $apiResponse->getStatusCode());
                $this->error("   Response Body: " . $apiResponse->getContent());
                $this->error("   Request URL: " . $apiResponse->getRequest()->getUrl());
                $this->error("   Request Method: " . $apiResponse->getRequest()->getMethod());
                $this->error("   Request Body: " . $apiResponse->getRequest()->getBody());
                
                // Log detalhado
                Log::error('Teste API Mercado Pago - Erro detalhado', [
                    'status_code' => $apiResponse->getStatusCode(),
                    'response_body' => $apiResponse->getContent(),
                    'request_url' => $apiResponse->getRequest()->getUrl(),
                    'request_method' => $apiResponse->getRequest()->getMethod(),
                    'request_body' => $apiResponse->getRequest()->getBody(),
                    'test_data' => $testData
                ]);
            }
            
            return 1;
        }
        
        $this->info("\n✅ Teste concluído com sucesso!");
        return 0;
    }
} 