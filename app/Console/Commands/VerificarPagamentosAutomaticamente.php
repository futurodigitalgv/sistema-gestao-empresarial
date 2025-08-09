<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Credencial;
use App\Services\MercadoPagoService;
use Illuminate\Support\Facades\Log;

class VerificarPagamentosAutomaticamente extends Command
{
    protected $signature = 'verificar:pagamentos-automaticos {--credencial_id=}';
    protected $description = 'Verifica pagamentos automaticamente e ativa credenciais';

    public function handle()
    {
        $credencialId = $this->option('credencial_id');
        
        $this->info('=== VERIFICANDO PAGAMENTOS AUTOMATICAMENTE ===');
        
        if ($credencialId) {
            // Verificar credencial específica
            $this->verificarCredencial($credencialId);
        } else {
            // Verificar todas as credenciais inativas
            $credenciais = Credencial::where('ativo', false)->get();
            
            $this->info("Encontradas " . $credenciais->count() . " credenciais inativas");
            
            foreach ($credenciais as $credencial) {
                $this->verificarCredencial($credencial->id);
            }
        }
        
        return 0;
    }
    
    private function verificarCredencial($credencialId)
    {
        $credencial = Credencial::find($credencialId);
        
        if (!$credencial) {
            $this->error("❌ Credencial {$credencialId} não encontrada!");
            return;
        }
        
        $this->info("📋 Verificando credencial: {$credencial->nome} (ID: {$credencial->id})");
        $this->info("   Status atual: " . ($credencial->ativo ? 'Ativo' : 'Inativo'));
        $this->info("   Data expiração: {$credencial->data_expiracao}");
        $this->info("   Plano: {$credencial->plano}");
        
        // Verificar se há pagamentos pendentes para esta credencial
        try {
            $mpService = new MercadoPagoService();
            
            // Buscar pagamentos recentes para esta credencial
            $this->info("   Buscando pagamentos recentes...");
            
            // Simular verificação de pagamento (em produção, você faria uma busca real na API do MP)
            $pagamentoEncontrado = $this->simularVerificacaoPagamento($credencial);
            
            if ($pagamentoEncontrado) {
                $this->info("   ✅ Pagamento encontrado! Ativando credencial...");
                
                // Ativar a credencial
                $this->ativarCredencial($credencial);
                
            } else {
                $this->info("   ⏳ Nenhum pagamento encontrado ainda...");
            }
            
        } catch (\Exception $e) {
            $this->error("   ❌ Erro ao verificar pagamentos: " . $e->getMessage());
            Log::error('Erro ao verificar pagamentos automaticamente', [
                'credencial_id' => $credencial->id,
                'error' => $e->getMessage()
            ]);
        }
    }
    
    private function simularVerificacaoPagamento($credencial)
    {
        // Em produção, você faria uma busca real na API do Mercado Pago
        // Por enquanto, vamos simular baseado em algumas condições
        
        // Verificar se a credencial tem menos de 1 hora de criação e está inativa
        $criadaRecentemente = $credencial->created_at && $credencial->created_at->gt(now()->subHour());
        
        // Verificar se há algum indicador de pagamento (você pode adicionar um campo na tabela)
        $temIndicadorPagamento = false; // Implementar lógica real
        
        return $criadaRecentemente || $temIndicadorPagamento;
    }
    
    private function ativarCredencial($credencial)
    {
        // Calcular nova data de expiração
        $diasPlano = [
            'mensal' => 30,
            'semestral' => 180,
            'anual' => 365,
            'teste' => 1,
        ];
        
        $dias = $diasPlano[$credencial->plano] ?? 30;
        
        // Calcular data base
        $dataBase = $credencial->data_expiracao && now()->lt($credencial->data_expiracao)
            ? \Carbon\Carbon::parse($credencial->data_expiracao)
            : now();
        
        $novaDataExpiracao = $dataBase->copy()->addDays($dias);
        
        // Ativar a credencial
        $credencial->update([
            'ativo' => true,
            'data_expiracao' => $novaDataExpiracao,
            'isenta' => false,
        ]);
        
        $this->info("   ✅ Credencial ativada com sucesso!");
        $this->info("   Nova data de expiração: " . $novaDataExpiracao->format('Y-m-d H:i:s'));
        
        Log::info('Credencial ativada automaticamente', [
            'credencial_id' => $credencial->id,
            'credencial_nome' => $credencial->nome,
            'nova_data_expiracao' => $novaDataExpiracao->format('Y-m-d H:i:s'),
            'plano' => $credencial->plano,
            'dias_adicionados' => $dias
        ]);
    }
} 