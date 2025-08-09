<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\WebhookController;
use Illuminate\Http\Request;
use App\Models\Credencial;

class SimularWebhookReal extends Command
{
    protected $signature = 'simular:webhook-real {credencial_id} {--payment_id=123456789}';
    protected $description = 'Simula um webhook real do Mercado Pago';

    public function handle()
    {
        $credencialId = $this->argument('credencial_id');
        $paymentId = $this->option('payment_id');
        
        $this->info('=== SIMULANDO WEBHOOK REAL ===');
        $this->info("Credencial ID: {$credencialId}");
        $this->info("Payment ID: {$paymentId}");
        
        // Buscar a credencial
        $credencial = Credencial::find($credencialId);
        if (!$credencial) {
            $this->error("❌ Credencial {$credencialId} não encontrada!");
            return 1;
        }
        
        $this->info("Credencial: {$credencial->nome}");
        $this->info("Status atual: " . ($credencial->ativo ? 'Ativo' : 'Inativo'));
        $this->info("Data expiração atual: {$credencial->data_expiracao}");
        $this->info("Plano: {$credencial->plano}");
        
        // Simular dados de webhook real do Mercado Pago
        $webhookData = [
            'action' => 'payment.updated',
            'api_version' => 'v1',
            'data' => ['id' => $paymentId],
            'date_created' => now()->toISOString(),
            'id' => $paymentId,
            'live_mode' => false,
            'type' => 'payment',
            'user_id' => 199806965,
            'external_reference' => (string)$credencialId,
            'metadata' => [
                'credencial_id' => $credencialId,
                'plano' => $credencial->plano
            ]
        ];
        
        $this->info('Enviando webhook simulado com dados reais...');
        $this->line('Dados: ' . json_encode($webhookData, JSON_PRETTY_PRINT));
        
        try {
            // Criar request simulado
            $request = new Request();
            $request->merge($webhookData);
            
            // Chamar webhook controller
            $controller = new WebhookController();
            $response = $controller->mercadopago($request);
            
            $this->info('✅ Webhook processado!');
            $this->info('Resposta: ' . $response->getContent());
            
            // Verificar se a credencial foi atualizada
            $credencial->refresh();
            
            $this->info('=== STATUS APÓS PROCESSAMENTO ===');
            $this->info("Status: " . ($credencial->ativo ? 'Ativo' : 'Inativo'));
            $this->info("Data expiração: {$credencial->data_expiracao}");
            $this->info("Isenta: " . ($credencial->isenta ? 'Sim' : 'Não'));
            
            if ($credencial->ativo) {
                $this->info('✅ Credencial ativada com sucesso!');
            } else {
                $this->warn('⚠️ Credencial não foi ativada. Verifique os logs.');
            }
            
        } catch (\Exception $e) {
            $this->error('❌ Erro ao processar webhook: ' . $e->getMessage());
            $this->error('Trace: ' . $e->getTraceAsString());
            return 1;
        }
        
        return 0;
    }
} 