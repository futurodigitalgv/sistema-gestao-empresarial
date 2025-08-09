<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Credencial;
use Illuminate\Support\Facades\Log;

class TestarAtivacaoCredencial extends Command
{
    protected $signature = 'testar:ativacao-credencial {credencial_id}';
    protected $description = 'Testa a ativação de uma credencial diretamente';

    public function handle()
    {
        $credencialId = $this->argument('credencial_id');
        
        $this->info('=== TESTANDO ATIVAÇÃO DE CREDENCIAL ===');
        
        $credencial = Credencial::find($credencialId);
        if (!$credencial) {
            $this->error("❌ Credencial {$credencialId} não encontrada!");
            return 1;
        }
        
        $this->info("📋 Credencial: {$credencial->nome} (ID: {$credencial->id})");
        $this->info("   Status atual: " . ($credencial->ativo ? 'Ativo' : 'Inativo'));
        $this->info("   Data expiração: {$credencial->data_expiracao}");
        $this->info("   Plano: {$credencial->plano}");
        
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
        
        $this->info('📅 Cálculos:');
        $this->info("   Dias do plano: {$dias}");
        $this->info("   Data base: " . $dataBase->format('Y-m-d H:i:s'));
        $this->info("   Nova data expiração: " . $novaDataExpiracao->format('Y-m-d H:i:s'));
        
        try {
            $this->info('🔄 Ativando credencial...');
            
            // Ativar a credencial
            $credencial->update([
                'ativo' => true,
                'data_expiracao' => $novaDataExpiracao,
                'isenta' => false,
            ]);
            
            $this->info('✅ Credencial ativada com sucesso!');
            
            // Verificar resultado
            $credencial->refresh();
            $this->info('📋 Status final:');
            $this->info("   Status: " . ($credencial->ativo ? 'Ativo' : 'Inativo'));
            $this->info("   Data expiração: {$credencial->data_expiracao}");
            
            Log::info('Credencial ativada via comando de teste', [
                'credencial_id' => $credencial->id,
                'credencial_nome' => $credencial->nome,
                'nova_data_expiracao' => $novaDataExpiracao->format('Y-m-d H:i:s'),
                'plano' => $credencial->plano,
                'dias_adicionados' => $dias
            ]);
            
        } catch (\Exception $e) {
            $this->error('❌ Erro ao ativar credencial: ' . $e->getMessage());
            
            Log::error('Erro ao ativar credencial via comando', [
                'credencial_id' => $credencial->id,
                'error' => $e->getMessage()
            ]);
            
            return 1;
        }
        
        return 0;
    }
} 