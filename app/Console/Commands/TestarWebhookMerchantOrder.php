<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use App\Http\Controllers\WebhookController;

class TestarWebhookMerchantOrder extends Command
{
    protected $signature = 'webhook:testar-merchant-order {merchant_order_id}';
    protected $description = 'Testa o webhook com um merchant_order_id específico';

    public function handle()
    {
        $merchantOrderId = $this->argument('merchant_order_id');
        
        $this->info("=== TESTANDO WEBHOOK COM MERCHANT ORDER ===");
        $this->info("Merchant Order ID: {$merchantOrderId}");
        
        // Simular dados do webhook recebido
        $webhookData = [
            'resource' => "https://api.mercadolibre.com/merchant_orders/{$merchantOrderId}",
            'topic' => 'merchant_order'
        ];
        
        $this->info("Dados do webhook simulado:");
        $this->info(json_encode($webhookData, JSON_PRETTY_PRINT));
        
        try {
            // Criar request simulado
            $request = new Request();
            $request->merge($webhookData);
            
            // Chamar webhook controller
            $controller = new WebhookController();
            $response = $controller->mercadopago($request);
            
            $this->info("✅ Webhook processado!");
            $this->info("Resposta: " . $response->getContent());
            $this->info("Status HTTP: " . $response->getStatusCode());
            
        } catch (\Exception $e) {
            $this->error("❌ Erro ao processar webhook: " . $e->getMessage());
            $this->error("Trace: " . $e->getTraceAsString());
            return 1;
        }
        
        return 0;
    }
}