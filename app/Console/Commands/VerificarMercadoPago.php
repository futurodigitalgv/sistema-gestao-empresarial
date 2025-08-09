<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Credencial;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class VerificarMercadoPago extends Command
{
    protected $signature = 'verificar:mercadopago {credencial_id}';
    protected $description = 'Verifica diretamente no Mercado Pago e mostra informações detalhadas';

    public function handle()
    {
        $credencialId = $this->argument('credencial_id');
        
        $this->info('=== VERIFICANDO MERCADO PAGO DIRETAMENTE ===');
        
        $credencial = Credencial::find($credencialId);
        if (!$credencial) {
            $this->error("❌ Credencial {$credencialId} não encontrada!");
            return 1;
        }
        
        $this->info("📋 Credencial: {$credencial->nome} (ID: {$credencial->id})");
        $this->info("   Status atual: " . ($credencial->ativo ? 'Ativo' : 'Inativo'));
        $this->info("   Plano atual: {$credencial->plano}");
        $this->info("   Data expiração: {$credencial->data_expiracao}");
        
        $accessToken = config('mercadopago.access_token');
        $this->info("🔑 Access Token: " . substr($accessToken, 0, 20) . "...");
        
        try {
            // 1. Verificar configurações
            $this->info('🔍 Verificando configurações...');
            $this->verificarConfiguracoes();
            
            // 2. Buscar pagamentos recentes
            $this->info('🔄 Buscando pagamentos recentes...');
            $pagamentos = $this->buscarPagamentosRecentes($accessToken);
            
            if (count($pagamentos) > 0) {
                $this->info("✅ Encontrados " . count($pagamentos) . " pagamentos recentes:");
                
                foreach ($pagamentos as $pagamento) {
                    $this->info("   📄 Pagamento ID: {$pagamento['id']}");
                    $this->info("      Status: {$pagamento['status']}");
                    $this->info("      Valor: R$ " . ($pagamento['transaction_amount'] ?? 'N/A'));
                    $this->info("      External Reference: " . ($pagamento['external_reference'] ?? 'N/A'));
                    $this->info("      Data: " . ($pagamento['date_created'] ?? 'N/A'));
                    $this->info("      Payment Method: " . ($pagamento['payment_method_id'] ?? 'N/A'));
                    
                    // Verificar se é o pagamento da credencial
                    if ($pagamento['external_reference'] == $credencialId || 
                        $pagamento['external_reference'] == (string)$credencialId) {
                        $this->info("      🎯 ✅ PAGAMENTO ENCONTRADO PARA ESTA CREDENCIAL!");
                        
                        if ($pagamento['status'] === 'approved') {
                            $this->info("      ✅ STATUS: APROVADO - Ativando credencial...");
                            $this->ativarCredencial($credencial, $pagamento['transaction_amount']);
                            return 0;
                        } else {
                            $this->info("      ⚠️  STATUS: {$pagamento['status']} - Aguardando aprovação");
                        }
                    }
                    $this->info("");
                }
            } else {
                $this->warn('⚠️  Nenhum pagamento encontrado nas últimas 24 horas');
            }
            
            // 3. Verificar preferências
            $this->info('🔍 Verificando preferências...');
            $this->verificarPreferencias($accessToken, $credencialId);
            
        } catch (\Exception $e) {
            $this->error('❌ Erro: ' . $e->getMessage());
            Log::error('Erro ao verificar Mercado Pago', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }
        
        return 0;
    }
    
    private function verificarConfiguracoes()
    {
        $accessToken = config('mercadopago.access_token');
        $publicKey = config('mercadopago.public_key');
        $environment = config('mercadopago.environment');
        
        $this->info("   Access Token: " . (!empty($accessToken) ? '✅ Configurado' : '❌ Não configurado'));
        $this->info("   Public Key: " . (!empty($publicKey) ? '✅ Configurado' : '❌ Não configurado'));
        $this->info("   Environment: {$environment}");
    }
    
    private function buscarPagamentosRecentes($accessToken)
    {
        // Buscar pagamentos sem filtro de data (últimos 30 dias por padrão)
        $url = "https://api.mercadopago.com/v1/payments/search";
        $params = [
            'sort' => 'date_created',
            'criteria' => 'desc'
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type' => 'application/json'
        ])->get($url, $params);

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
            
            return $pagamentosRecentes;
        } else {
            $this->error("❌ Erro na API: " . $response->status() . " - " . $response->body());
            return [];
        }
    }
    
    private function verificarPreferencias($accessToken, $credencialId)
    {
        $url = "https://api.mercadopago.com/checkout/preferences/search";
        $params = [
            'external_reference' => $credencialId,
            'sort' => 'date_created',
            'criteria' => 'desc'
        ];

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
            'Content-Type' => 'application/json'
        ])->get($url, $params);

        if ($response->successful()) {
            $data = $response->json();
            $preferencias = $data['results'] ?? [];
            
            if (count($preferencias) > 0) {
                $this->info("   ✅ Encontradas " . count($preferencias) . " preferências:");
                
                foreach ($preferencias as $pref) {
                    $this->info("      • ID: {$pref['id']}");
                    $this->info("        External Reference: " . ($pref['external_reference'] ?? 'N/A'));
                    $this->info("        Data: " . ($pref['date_created'] ?? 'N/A'));
                }
            } else {
                $this->info("   ❌ Nenhuma preferência encontrada");
            }
        } else {
            $this->error("   ❌ Erro ao buscar preferências: " . $response->status());
        }
    }
    
    private function ativarCredencial($credencial, $valor)
    {
        // Determinar plano baseado no valor
        $plano = $this->determinarPlano($valor);
        
        // Calcular nova data de expiração
        $diasPlano = [
            'mensal' => 30,
            'semestral' => 180,
            'anual' => 365,
            'teste' => 1,
        ];

        $dias = $diasPlano[$plano] ?? 30;
        $novaDataExpiracao = now()->addDays($dias);

        // Ativar a credencial
        $credencial->update([
            'ativo' => true,
            'data_expiracao' => $novaDataExpiracao,
            'plano' => $plano,
            'isenta' => false,
        ]);

        $this->info("   🎉 Credencial ativada!");
        $this->info("   Plano: {$plano}");
        $this->info("   Nova expiração: {$novaDataExpiracao->format('Y-m-d H:i:s')}");
        $this->info("   Dias adicionados: {$dias}");
    }
    
    private function determinarPlano($valor)
    {
        if ($valor == 0.50) return 'teste';
        if ($valor == 29.90) return 'mensal';
        if ($valor == 149.90) return 'semestral';
        if ($valor == 299.90) return 'anual';
        
        return 'teste'; // Padrão
    }
} 