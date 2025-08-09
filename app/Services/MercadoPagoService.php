<?php

namespace App\Services;

use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\Client\Payment\PaymentClient;
use MercadoPago\MercadoPagoConfig;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http; // Added this import for Http facade

class MercadoPagoService
{
    private $client;
    private $accessToken; // Added this property

    public function __construct()
    {
        MercadoPagoConfig::setAccessToken(config('mercadopago.access_token'));
        $this->accessToken = config('mercadopago.access_token'); // Initialize accessToken
        $this->client = new PreferenceClient();
    }

    public function createPreference($plano, $credencial, $precos)
    {
        try {
            Log::info('Criando preferência de pagamento...');
            
            // Verificar configurações
            $accessToken = config('mercadopago.access_token');
            $publicKey = config('mercadopago.public_key');
            $environment = config('mercadopago.environment');
            
            Log::info('Verificando configurações do Mercado Pago', [
                'access_token_exists' => !empty($accessToken),
                'public_key_exists' => !empty($publicKey),
                'environment' => $environment,
                'access_token_length' => strlen($accessToken ?? ''),
                'public_key_length' => strlen($publicKey ?? '')
            ]);
            
            if (empty($accessToken)) {
                throw new \Exception('MP_ACCESS_TOKEN não configurado');
            }
            
            if (empty($publicKey)) {
                throw new \Exception('MP_PUBLIC_KEY não configurado');
            }
            
            // Verificar se o plano existe no array de preços
            if (!isset($precos[$plano])) {
                throw new \Exception("Plano '{$plano}' não encontrado no array de preços");
            }

            $preco = $precos[$plano];
            
            Log::info('Criando preferência do Mercado Pago', [
                'plano' => $plano,
                'credencial_id' => $credencial->id,
                'credencial_nome' => $credencial->nome,
                'preco' => $preco,
                'preco_em_reais' => $preco / 100
            ]);

            $preference_data = [
                "items" => [
                    [
                        "id" => "plano_" . $plano,
                        "title" => "Plano " . ucfirst($plano) . " - " . $credencial->nome,
                        "quantity" => 1,
                        "unit_price" => $precos[$plano] / 100, // Converter de centavos para reais
                        "currency_id" => "BRL"
                    ]
                ],
                "back_urls" => [
                    "success" => "https://minhagestaopro.com/credenciais/" . $credencial->id . "/sucesso",
                    "failure" => "https://minhagestaopro.com/credenciais/" . $credencial->id . "/renovar",
                    "pending" => "https://minhagestaopro.com/credenciais/" . $credencial->id . "/renovar"
                ],
                "auto_return" => "all",
                "external_reference" => (string)$credencial->id,
                "expires" => true,
                "expiration_date_to" => now()->addHours(24)->toISOString(),
                "payer" => [
                    "email" => "teste@exemplo.com" // Email de teste para evitar erro de pagamento próprio
                ],
                "metadata" => [
                    "credencial_id" => $credencial->id,
                    "plano" => $plano
                ]
            ];
            
            Log::info('Dados da preferência que serão enviados', [
                'preference_data' => $preference_data,
                'mp_public_key' => config('mercadopago.public_key'),
                'mp_access_token' => !empty(config('mercadopago.access_token')) ? 'Configurado (' . strlen(config('mercadopago.access_token')) . ' chars)' : 'Não configurado',
                'mp_environment' => config('mercadopago.environment')
            ]);

            $preference = $this->client->create($preference_data);

            Log::info('Preferência do Mercado Pago criada com sucesso', [
                'preference_id' => $preference->id,
                'init_point' => $preference->init_point
            ]);

            return $preference;

        } catch (\Exception $e) {
            Log::error('Erro ao criar preferência do Mercado Pago', [
                'error' => $e->getMessage(),
                'error_class' => get_class($e),
                'plano' => $plano,
                'credencial_id' => $credencial->id,
                'request_all' => request()->all(),
                'app_env' => config('app.env'),
                'app_debug' => config('app.debug')
            ]);
            
            // Se for erro da API do Mercado Pago, tentar capturar mais detalhes
            if (method_exists($e, 'getApiResponse')) {
                $apiResponse = $e->getApiResponse();
                Log::error('Resposta da API do Mercado Pago', [
                    'api_response' => $apiResponse
                ]);
            }
            
            // Capturar detalhes específicos do erro do Mercado Pago
            if ($e instanceof \MercadoPago\Exceptions\MPApiException) {
                $apiResponse = $e->getApiResponse();
                Log::error('Detalhes do erro da API do Mercado Pago', [
                    'status_code' => $apiResponse->getStatusCode(),
                    'response_body' => $apiResponse->getContent(),
                    'response_headers' => $apiResponse->getHeaders(),
                    'request_url' => $apiResponse->getRequest()->getUrl(),
                    'request_method' => $apiResponse->getRequest()->getMethod(),
                    'request_body' => $apiResponse->getRequest()->getBody()
                ]);
            }
            
            throw $e;
        }
    }

    public function getPaymentStatus($paymentId)
    {
        try {
            $client = new PaymentClient();
            $payment = $client->get($paymentId);
            
            Log::info('Status do pagamento consultado', [
                'payment_id' => $paymentId,
                'status' => $payment->status,
                'external_reference' => $payment->external_reference
            ]);

            return $payment;
        } catch (\Exception $e) {
            Log::error('Erro ao consultar status do pagamento', [
                'payment_id' => $paymentId,
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    public function getPayment($paymentId)
    {
        try {
            // Usar HTTP direto em vez do PaymentClient para ter controle sobre SSL
            $url = "https://api.mercadopago.com/v1/payments/{$paymentId}";
            
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->accessToken,
                'Content-Type' => 'application/json'
            ])
            ->withOptions([
                'verify' => false, // Desabilitar verificação SSL
                'timeout' => 30
            ])
            ->get($url);
            
            if (!$response->successful()) {
                Log::error('Erro ao obter pagamento via HTTP', [
                    'payment_id' => $paymentId,
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);
                return null;
            }
            
            $payment = (object) $response->json();
            
            Log::info('Pagamento obtido com sucesso', [
                'payment_id' => $paymentId,
                'status' => $payment->status,
                'external_reference' => $payment->external_reference
            ]);

            return $payment;
        } catch (\Exception $e) {
            Log::error('Erro ao obter pagamento', [
                'payment_id' => $paymentId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public function getPaymentsByExternalReference($externalReference)
    {
        try {
            Log::info('Buscando pagamentos por external_reference', [
                'external_reference' => $externalReference
            ]);

            $url = "https://api.mercadopago.com/v1/payments/search";
            $params = [
                'external_reference' => $externalReference,
                'sort' => 'date_created',
                'criteria' => 'desc'
            ];

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->accessToken,
                'Content-Type' => 'application/json'
            ])
            ->withOptions([
                'verify' => false, // Desabilitar verificação SSL para desenvolvimento
                'timeout' => 30
            ])
            ->get($url, $params);

            if ($response->successful()) {
                $data = $response->json();
                $pagamentos = $data['results'] ?? [];
                
                // Filtrar apenas pagamentos das últimas 24 horas
                $pagamentosRecentes = [];
                $dataLimite = now()->subDay();
                
                foreach ($pagamentos as $pagamento) {
                    $dataPagamento = \Carbon\Carbon::parse($pagamento['date_created']);
                    if ($dataPagamento->gt($dataLimite)) {
                        $pagamentosRecentes[] = $pagamento;
                    }
                }
                
                Log::info('Pagamentos encontrados', [
                    'count' => count($pagamentosRecentes),
                    'external_reference' => $externalReference
                ]);

                return $pagamentosRecentes;
            } else {
                Log::error('Erro ao buscar pagamentos', [
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);
                return [];
            }

        } catch (\Exception $e) {
            Log::error('Erro ao buscar pagamentos por external_reference', [
                'external_reference' => $externalReference,
                'error' => $e->getMessage()
            ]);
            return [];
        }
    }

    public function getMerchantOrder($merchantOrderId)
    {
        try {
            Log::info('Buscando merchant order', [
                'merchant_order_id' => $merchantOrderId
            ]);

            $url = "https://api.mercadopago.com/merchant_orders/{$merchantOrderId}";

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->accessToken,
                'Content-Type' => 'application/json'
            ])
            ->withOptions([
                'verify' => false, // Desabilitar verificação SSL para desenvolvimento
                'timeout' => 30
            ])
            ->get($url);

            if ($response->successful()) {
                $merchantOrder = $response->json();
                
                Log::info('Merchant order obtida com sucesso', [
                    'merchant_order_id' => $merchantOrderId,
                    'payments_count' => count($merchantOrder['payments'] ?? []),
                    'external_reference' => $merchantOrder['external_reference'] ?? null
                ]);

                return (object) $merchantOrder;
            } else {
                Log::error('Erro ao obter merchant order', [
                    'merchant_order_id' => $merchantOrderId,
                    'status' => $response->status(),
                    'response' => $response->body()
                ]);
                return null;
            }
        } catch (\Exception $e) {
            Log::error('Erro ao obter merchant order', [
                'merchant_order_id' => $merchantOrderId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return null;
        }
    }
} 