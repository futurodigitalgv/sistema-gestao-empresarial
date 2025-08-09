<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Credencial;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TestarWebhookDireto extends Command
{
    protected $signature = 'testar:webhook-direto {credencial_id}';
    protected $description = 'Testa o webhook diretamente chamando o controller';

    public function handle()
    {
        $credencialId = $this->argument('credencial_id');
        
        $this->info('=== TESTANDO WEBHOOK DIRETAMENTE ===');
        
        $credencial = Credencial::find($credencialId);
        if (!$credencial) {
            $this->error("❌ Credencial {$credencialId} não encontrada!");
            return 1;
        }
        
        $this->info("📋 Credencial: {$credencial->nome} (ID: {$credencial->id})");
        $this->info("   Status atual: " . ($credencial->ativo ? 'Ativo' : 'Inativo'));
        $this->info("   Data expiração: {$credencial->data_expiracao}");
        $this->info("   Plano: {$credencial->plano}");
        
        // Dados do webhook
        $webhookData = [
            'action' => 'payment.updated',
            'api_version' => 'v1',
            'data' => [
                'id' => '123456789'
            ],
            'date_created' => now()->toISOString(),
            'id' => '123456789',
            'live_mode' => false,
            'type' => 'payment',
            'user_id' => 199806965,
            'external_reference' => $credencialId,
            'metadata' => [
                'credencial_id' => $credencialId,
                'plano' => $credencial->plano
            ]
        ];
        
        $this->info('📤 Enviando dados do webhook...');
        $this->info('   Dados: ' . json_encode($webhookData, JSON_PRETTY_PRINT));
        
        try {
            // Testar via HTTP direto
            $this->info('🔄 Testando via HTTP...');
            
            $response = Http::withoutVerifying()
                ->post('https://minhagestaopro.com/webhook/mercadopago/alt', $webhookData);
            
            $this->info('✅ Resposta recebida!');
            $this->info('   Status Code: ' . $response->status());
            $this->info('   Response: ' . $response->body());
            
            // Verificar se a credencial foi ativada
            $credencial->refresh();
            $this->info('📋 Status da credencial após webhook:');
            $this->info("   Status: " . ($credencial->ativo ? 'Ativo' : 'Inativo'));
            $this->info("   Data expiração: {$credencial->data_expiracao}");
            
            if ($credencial->ativo) {
                $this->info('🎉 Credencial ativada com sucesso!');
            } else {
                $this->warn('⚠️  Credencial não foi ativada');
            }
            
        } catch (\Exception $e) {
            $this->error('❌ Erro ao processar webhook: ' . $e->getMessage());
            
            Log::error('Erro ao testar webhook diretamente', [
                'credencial_id' => $credencialId,
                'error' => $e->getMessage()
            ]);
            
            return 1;
        }
        
        return 0;
    }
} 