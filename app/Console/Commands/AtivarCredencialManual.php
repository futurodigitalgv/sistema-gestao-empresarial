<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Credencial;
use Illuminate\Support\Facades\Log;

class AtivarCredencialManual extends Command
{
    protected $signature = 'credencial:ativar {credencial_id} {plano}';
    protected $description = 'Ativa manualmente uma credencial com o plano especificado';

    public function handle()
    {
        $credencialId = $this->argument('credencial_id');
        $plano = $this->argument('plano');
        
        $this->info("=== ATIVAÇÃO MANUAL DE CREDENCIAL ===");
        $this->info("Credencial ID: {$credencialId}");
        $this->info("Plano: {$plano}");
        
        $credencial = Credencial::find($credencialId);
        if (!$credencial) {
            $this->error("❌ Credencial não encontrada!");
            return 1;
        }
        
        $this->info("Credencial: {$credencial->nome}");
        $this->info("Status atual: " . ($credencial->ativo ? 'Ativo' : 'Inativo'));
        $this->info("Plano atual: {$credencial->plano}");
        $this->info("Expira em: {$credencial->data_expiracao}");
        
        $planosValidos = ['mensal', 'semestral', 'anual', 'teste'];
        if (!in_array($plano, $planosValidos)) {
            $this->error("❌ Plano inválido! Planos válidos: " . implode(', ', $planosValidos));
            return 1;
        }
        
        $diasPlano = [
            'mensal' => 30, 'semestral' => 180, 'anual' => 365, 'teste' => 1,
        ];
        $dias = $diasPlano[$plano] ?? 30;
        
        // Calcular nova data de expiração
        $dataBase = $credencial->data_expiracao && now()->lt($credencial->data_expiracao)
            ? \Carbon\Carbon::parse($credencial->data_expiracao)
            : now();
        $novaDataExpiracao = $dataBase->copy()->addDays($dias);
        
        $this->info("Nova data de expiração: {$novaDataExpiracao}");
        $this->info("Dias adicionados: {$dias}");
        
        // Ativar automaticamente sem confirmação
        try {
            $credencial->update([
                'ativo' => true,
                'data_expiracao' => $novaDataExpiracao,
                'plano' => $plano,
                'isenta' => false,
            ]);
            
            Log::info('Credencial ativada manualmente', [
                'credencial_id' => $credencial->id,
                'plano' => $plano,
                'nova_data_expiracao' => $novaDataExpiracao,
                'dias_adicionados' => $dias
            ]);
            
            $this->info("✅ Credencial ativada com sucesso!");
            $this->info("Status: Ativo");
            $this->info("Plano: {$plano}");
            $this->info("Expira em: {$novaDataExpiracao}");
            
        } catch (\Exception $e) {
            $this->error("❌ Erro ao ativar credencial: " . $e->getMessage());
            Log::error('Erro ao ativar credencial manualmente', [
                'credencial_id' => $credencialId,
                'plano' => $plano,
                'error' => $e->getMessage()
            ]);
            return 1;
        }
        
        return 0;
    }
}