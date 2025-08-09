<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\MercadoPagoService;
use App\Models\Credencial;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\MercadoPagoConfig;

class TestarMercadoPagoDetalhado extends Command
{
    protected $signature = 'testar:mercadopago-detalhado {credencial_id} {plano}';
    protected $description = 'Testa detalhadamente a conexão com o Mercado Pago';

    public function handle()
    {
        $credencialId = $this->argument('credencial_id');
        $plano = $this->argument('plano');

        $this->info("=== TESTE DETALHADO DO MERCADO PAGO ===");
        
        // 1. Verificar configurações
        $this->info("\n1. Verificando configurações:");
        $this->info("   MP_PUBLIC_KEY: " . (!empty(config('mercadopago.public_key')) ? 'Configurado (' . strlen(config('mercadopago.public_key')) . ' chars)' : 'Não configurado'));
        $this->info("   MP_ACCESS_TOKEN: " . (!empty(config('mercadopago.access_token')) ? 'Configurado (' . strlen(config('mercadopago.access_token')) . ' chars)' : 'Não configurado'));
        $this->info("   MP_ENVIRONMENT: " . config('mercadopago.environment'));
        $this->info("   APP_ENV: " . config('app.env'));
        $this->info("   APP_URL: " . config('app.url'));

        // 2. Verificar credencial
        $credencial = Credencial::find($credencialId);
        if (!$credencial) {
            $this->error("Credencial não encontrada!");
            return 1;
        }

        $this->info("\n2. Dados da credencial:");
        $this->info("   ID: " . $credencial->id);
        $this->info("   Nome: " . $credencial->nome);
        $this->info("   Credencial: " . $credencial->credencial);

        // 3. Definir preços
        $precos = [
            'mensal' => 2990, // R$ 29,90
            'semestral' => 14990, // R$ 149,90
            'anual' => 29990, // R$ 299,90
            'teste' => 100, // R$ 1,00
        ];

        if (!isset($precos[$plano])) {
            $this->error("Plano inválido! Planos disponíveis: " . implode(', ', array_keys($precos)));
            return 1;
        }

        $this->info("\n3. Dados do plano:");
        $this->info("   Plano: " . $plano);
        $this->info("   Preço: R$ " . number_format($precos[$plano] / 100, 2, ',', '.'));

        // 4. Testar configuração do Mercado Pago
        $this->info("\n4. Testando configuração do Mercado Pago:");
        try {
            MercadoPagoConfig::setAccessToken(config('mercadopago.access_token'));
            $this->info("   ✅ Access Token configurado");
        } catch (\Exception $e) {
            $this->error("   ❌ Erro ao configurar Access Token: " . $e->getMessage());
            return 1;
        }

        // 5. Testar criação de preferência
        $this->info("\n5. Testando criação de preferência:");
        try {
            $mpService = new MercadoPagoService();
            
            // Dados que serão enviados
            $preference_data = [
                "items" => [
                    [
                        "id" => "plano_" . $plano,
                        "title" => "Plano " . ucfirst($plano) . " - " . $credencial->nome,
                        "quantity" => 1,
                        "unit_price" => $precos[$plano] / 100,
                        "currency_id" => "BRL"
                    ]
                ],
                "back_urls" => [
                    "success" => "https://minhagestaopro.com/credenciais/" . $credencial->id . "/checkout/sucesso",
                    "failure" => "https://minhagestaopro.com/credenciais/" . $credencial->id . "/renovar",
                    "pending" => "https://minhagestaopro.com/credenciais/" . $credencial->id . "/renovar"
                ],
                "auto_return" => "approved",
                "external_reference" => (string)$credencial->id,
                "notification_url" => "https://minhagestaopro.com/api/webhook/mercadopago",
                "metadata" => [
                    "credencial_id" => $credencial->id,
                    "plano" => $plano
                ]
            ];

            $this->info("   Dados que serão enviados:");
            $this->info("   " . json_encode($preference_data, JSON_PRETTY_PRINT));

            $preference = $mpService->createPreference($plano, $credencial, $precos);
            
            $this->info("   ✅ Preferência criada com sucesso!");
            $this->info("   ID da preferência: " . $preference->id);
            $this->info("   URL de pagamento: " . $preference->init_point);

        } catch (\Exception $e) {
            $this->error("   ❌ Erro ao criar preferência: " . $e->getMessage());
            
            if ($e instanceof \MercadoPago\Exceptions\MPApiException) {
                $this->error("   Status Code: " . $e->getApiResponse()->getStatusCode());
                $this->error("   Response Body: " . $e->getApiResponse()->getContent());
            }
            
            return 1;
        }

        $this->info("\n✅ Teste concluído com sucesso!");
        return 0;
    }
} 