<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use MercadoPago\Client\Common\RequestOptions;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\MercadoPagoConfig;
use Illuminate\Support\Facades\Log;

class VerificarCredenciaisMP extends Command
{
    protected $signature = 'verificar:credenciais-mp';
    protected $description = 'Verifica se as credenciais do Mercado Pago estão válidas';

    public function handle()
    {
        $this->info("=== VERIFICAÇÃO DE CREDENCIAIS DO MERCADO PAGO ===");
        
        // 1. Verificar configurações
        $this->info("\n1. Configurações atuais:");
        $this->info("   MP_PUBLIC_KEY: " . config('mercadopago.public_key'));
        $this->info("   MP_ACCESS_TOKEN: " . (!empty(config('mercadopago.access_token')) ? 'Configurado (' . strlen(config('mercadopago.access_token')) . ' chars)' : 'Não configurado'));
        $this->info("   MP_ENVIRONMENT: " . config('mercadopago.environment'));
        
        // 2. Verificar se as credenciais são de teste
        $accessToken = config('mercadopago.access_token');
        $publicKey = config('mercadopago.public_key');
        
        if (strpos($accessToken, 'TEST-') === 0) {
            $this->info("   ✅ Access Token é de TESTE");
        } else {
            $this->warn("   ⚠️ Access Token parece ser de PRODUÇÃO");
        }
        
        if (strpos($publicKey, 'TEST-') === 0) {
            $this->info("   ✅ Public Key é de TESTE");
        } else {
            $this->warn("   ⚠️ Public Key parece ser de PRODUÇÃO");
        }
        
        // 3. Testar configuração
        $this->info("\n2. Testando configuração:");
        try {
            MercadoPagoConfig::setAccessToken($accessToken);
            $this->info("   ✅ Access Token configurado com sucesso");
        } catch (\Exception $e) {
            $this->error("   ❌ Erro ao configurar Access Token: " . $e->getMessage());
            return 1;
        }
        
        // 4. Testar cliente
        $this->info("\n3. Testando cliente da API:");
        try {
            $client = new PreferenceClient();
            $this->info("   ✅ Cliente criado com sucesso");
        } catch (\Exception $e) {
            $this->error("   ❌ Erro ao criar cliente: " . $e->getMessage());
            return 1;
        }
        
        // 5. Testar requisição simples
        $this->info("\n4. Testando requisição simples:");
        try {
            // Tentar listar preferências (requisição simples)
            $preferences = $client->list();
            $this->info("   ✅ Conexão com API estabelecida");
            $this->info("   Total de preferências: " . count($preferences));
            
        } catch (\Exception $e) {
            $this->error("   ❌ Erro na conexão com API: " . $e->getMessage());
            
            if ($e instanceof \MercadoPago\Exceptions\MPApiException) {
                $apiResponse = $e->getApiResponse();
                $this->error("   Status Code: " . $apiResponse->getStatusCode());
                $this->error("   Response Body: " . $apiResponse->getContent());
                
                // Verificar se é erro de autenticação
                if ($apiResponse->getStatusCode() === 401) {
                    $this->error("   ❌ ERRO DE AUTENTICAÇÃO - Credenciais inválidas!");
                } elseif ($apiResponse->getStatusCode() === 403) {
                    $this->error("   ❌ ERRO DE PERMISSÃO - Token sem permissão!");
                }
            }
            
            return 1;
        }
        
        // 6. Verificar ambiente
        $this->info("\n5. Verificação de ambiente:");
        if (config('mercadopago.environment') === 'sandbox') {
            $this->info("   ✅ Ambiente configurado como SANDBOX (teste)");
        } else {
            $this->warn("   ⚠️ Ambiente configurado como PRODUCTION");
        }
        
        // 7. Sugestões
        $this->info("\n6. Sugestões:");
        if (strpos($accessToken, 'TEST-') === 0 && config('mercadopago.environment') !== 'sandbox') {
            $this->warn("   ⚠️ Você está usando credenciais de TESTE mas o ambiente está configurado como PRODUCTION");
            $this->info("   Recomendação: MP_ENVIRONMENT=sandbox");
        }
        
        if (strpos($accessToken, 'APP-') === 0 && config('mercadopago.environment') !== 'production') {
            $this->warn("   ⚠️ Você está usando credenciais de PRODUÇÃO mas o ambiente está configurado como SANDBOX");
            $this->info("   Recomendação: MP_ENVIRONMENT=production");
        }
        
        $this->info("\n✅ Verificação concluída!");
        return 0;
    }
} 