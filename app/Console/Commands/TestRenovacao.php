<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestRenovacao extends Command
{
    protected $signature = 'test:renovacao {credencial_id}';
    protected $description = 'Testa o processo de renovação de uma credencial';

    public function handle()
    {
        $credencialId = $this->argument('credencial_id');
        
        $this->info("=== TESTE DE RENOVAÇÃO ===");
        $this->info("Credencial ID: {$credencialId}");
        
        try {
            $credencial = \App\Models\Credencial::find($credencialId);
            
            if (!$credencial) {
                $this->error("❌ Credencial não encontrada");
                return 1;
            }
            
            $this->info("✅ Credencial encontrada:");
            $this->info("   Nome: {$credencial->nome}");
            $this->info("   Credencial: {$credencial->credencial}");
            $this->info("   Ativo: " . ($credencial->ativo ? 'Sim' : 'Não'));
            $this->info("   Plano: {$credencial->plano}");
            $this->info("   Data Expiração: " . ($credencial->data_expiracao ? $credencial->data_expiracao->format('d/m/Y H:i:s') : 'Não definida'));
            $this->info("   Isenta: " . ($credencial->isenta ? 'Sim' : 'Não'));
            
            // Verificar se é isenta
            $isCredencialIsenta = in_array($credencial->credencial, ['Loja1', 'Futuro']);
            $this->info("   É isenta (Loja1/Futuro): " . ($isCredencialIsenta ? 'Sim' : 'Não'));
            
            // Verificar se está expirada
            $expirada = $credencial->data_expiracao ? now()->gt($credencial->data_expiracao) : true;
            $this->info("   Está expirada: " . ($expirada ? 'Sim' : 'Não'));
            
            $this->info("\n=== FLUXO DE RENOVAÇÃO ===");
            $this->info("1. Acesse: http://minhagestaopro.com/credenciais/{$credencialId}/renovar");
            $this->info("2. Escolha um plano");
            $this->info("3. Será redirecionado para o Mercado Pago");
            $this->info("4. Após o pagamento, o webhook ativará a credencial");
            
            if ($isCredencialIsenta) {
                $this->warn("\n⚠️ Esta credencial é isenta (Loja1/Futuro)");
                $this->info("   - Deve ter acesso normal ao sistema");
                $this->info("   - Não precisa de pagamento");
            }
            
            if ($expirada) {
                $this->warn("\n⚠️ Esta credencial está expirada");
                $this->info("   - Será redirecionada para tela de renovação");
                $this->info("   - Precisa escolher um novo plano");
            } else {
                $this->info("\n✅ Esta credencial ainda está ativa");
                $this->info("   - Tem acesso normal ao sistema");
            }
            
            // Simular o cálculo de nova data de expiração
            $this->info("\n=== SIMULAÇÃO DE NOVA DATA ===");
            $diasPlano = [
                'mensal' => 30,
                'semestral' => 180,
                'anual' => 365,
                'teste' => 1,
            ];
            
            foreach ($diasPlano as $plano => $dias) {
                $dataBase = $credencial->data_expiracao && now()->lt($credencial->data_expiracao)
                    ? \Carbon\Carbon::parse($credencial->data_expiracao)
                    : now();
                
                $novaData = $dataBase->copy()->addDays($dias);
                $this->info("   {$plano}: " . $novaData->format('d/m/Y H:i:s') . " (+{$dias} dias)");
            }
            
        } catch (\Exception $e) {
            $this->error("❌ Erro ao testar renovação: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
} 