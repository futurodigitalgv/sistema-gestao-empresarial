<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Credencial;
use App\Services\MercadoPagoService;
use Carbon\Carbon;

class VerificarPagamentoManual extends Command
{
    protected $signature = 'verificar:pagamento {credencial_id}';
    protected $description = 'Verifica pagamentos manualmente e ativa credenciais';

    public function handle()
    {
        $credencialId = $this->argument('credencial_id');
        
        $this->info('=== VERIFICANDO PAGAMENTO MANUALMENTE ===');
        
        $credencial = Credencial::find($credencialId);
        if (!$credencial) {
            $this->error("❌ Credencial {$credencialId} não encontrada!");
            return 1;
        }
        
        $this->info("📋 Credencial: {$credencial->nome} (ID: {$credencial->id})");
        $this->info("   Status atual: " . ($credencial->ativo ? 'Ativo' : 'Inativo'));
        $this->info("   Plano atual: {$credencial->plano}");
        $this->info("   Data expiração: {$credencial->data_expiracao}");
        
        try {
            $this->info('🔄 Verificando pagamentos...');
            
            $mpService = new MercadoPagoService();
            
            // Tentar diferentes external_references
            $externalReferences = [
                $credencialId,
                (string)$credencialId,
                $credencial->credencial,
                $credencial->nome
            ];
            
            foreach ($externalReferences as $ref) {
                $this->info("   Buscando com external_reference: '{$ref}'");
                $pagamentos = $mpService->getPaymentsByExternalReference($ref);
                
                if (count($pagamentos) > 0) {
                    $this->info("   ✅ Encontrados " . count($pagamentos) . " pagamentos com '{$ref}'");
                    
                    foreach ($pagamentos as $pagamento) {
                        $this->info("   • ID: {$pagamento->id}");
                        $this->info("     Status: {$pagamento->status}");
                        $this->info("     Valor: R$ " . ($pagamento->transaction_amount ?? 'N/A'));
                        $this->info("     Data: " . ($pagamento->date_created ?? 'N/A'));
                        $this->info("     External Reference: " . ($pagamento->external_reference ?? 'N/A'));
                        
                        if ($pagamento->status === 'approved') {
                            $this->info('✅ Pagamento aprovado encontrado!');
                            
                            // Determinar plano baseado no valor
                            $plano = $this->determinarPlano($pagamento->transaction_amount);
                            
                            $this->info("   Plano detectado: {$plano}");
                            
                            // Ativar credencial
                            $this->ativarCredencial($credencial, $plano);
                            
                            $this->info('🎉 Credencial ativada com sucesso!');
                            return 0;
                        }
                    }
                } else {
                    $this->info("   ❌ Nenhum pagamento encontrado com '{$ref}'");
                }
            }
            
            // Se não encontrou, buscar todos os pagamentos recentes
            $this->info('🔄 Buscando todos os pagamentos recentes...');
            $todosPagamentos = $this->buscarTodosPagamentos($mpService);
            
            if (count($todosPagamentos) > 0) {
                $this->info("   Encontrados " . count($todosPagamentos) . " pagamentos recentes:");
                
                foreach ($todosPagamentos as $pagamento) {
                    $this->info("   • ID: {$pagamento->id}");
                    $this->info("     Status: {$pagamento->status}");
                    $this->info("     Valor: R$ " . ($pagamento->transaction_amount ?? 'N/A'));
                    $this->info("     External Reference: " . ($pagamento->external_reference ?? 'N/A'));
                    $this->info("     Data: " . ($pagamento->date_created ?? 'N/A'));
                    
                    // Verificar se é o pagamento correto
                    if ($pagamento->status === 'approved' && 
                        ($pagamento->external_reference == $credencialId || 
                         $pagamento->external_reference == (string)$credencialId)) {
                        
                        $this->info('✅ Pagamento aprovado encontrado!');
                        
                        $plano = $this->determinarPlano($pagamento->transaction_amount);
                        $this->info("   Plano detectado: {$plano}");
                        
                        $this->ativarCredencial($credencial, $plano);
                        $this->info('🎉 Credencial ativada com sucesso!');
                        return 0;
                    }
                }
            }
            
            $this->warn('⚠️  Nenhum pagamento aprovado encontrado');
            
        } catch (\Exception $e) {
            $this->error('❌ Erro ao verificar pagamento: ' . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
    
    private function determinarPlano($valor)
    {
        $valorEmReais = $valor;
        
        if ($valorEmReais == 0.50) return 'teste';
        if ($valorEmReais == 29.90) return 'mensal';
        if ($valorEmReais == 149.90) return 'semestral';
        if ($valorEmReais == 299.90) return 'anual';
        
        return 'teste'; // Padrão
    }
    
    private function ativarCredencial($credencial, $plano)
    {
        // Calcular nova data de expiração
        $diasPlano = [
            'mensal' => 30,
            'semestral' => 180,
            'anual' => 365,
            'teste' => 1,
        ];

        $dias = $diasPlano[$plano] ?? 30;

        // Calcular data base
        $dataBase = $credencial->data_expiracao && now()->lt($credencial->data_expiracao)
            ? Carbon::parse($credencial->data_expiracao)
            : now();

        $novaDataExpiracao = $dataBase->copy()->addDays($dias);

        // Ativar a credencial
        $credencial->update([
            'ativo' => true,
            'data_expiracao' => $novaDataExpiracao,
            'plano' => $plano,
            'isenta' => false,
        ]);

        $this->info("   Nova data expiração: {$novaDataExpiracao->format('Y-m-d H:i:s')}");
        $this->info("   Dias adicionados: {$dias}");
    }

    private function buscarTodosPagamentos($mpService)
    {
        try {
            // Buscar pagamentos das últimas 24 horas sem filtro
            $dataInicio = now()->subDay()->toISOString();
            $dataFim = now()->toISOString();

            $url = "https://api.mercadopago.com/v1/payments/search";
            $params = [
                'date_created_from' => $dataInicio,
                'date_created_to' => $dataFim,
                'sort' => 'date_created',
                'criteria' => 'desc'
            ];

            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'Authorization' => 'Bearer ' . config('mercadopago.access_token'),
                'Content-Type' => 'application/json'
            ])->get($url, $params);

            if ($response->successful()) {
                $data = $response->json();
                return $data['results'] ?? [];
            }
            
            return [];
        } catch (\Exception $e) {
            return [];
        }
    }
} 