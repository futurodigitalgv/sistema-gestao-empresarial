<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Credencial;

class VerificarStatusCredencial extends Command
{
    protected $signature = 'verificar:status-credencial {credencial_id}';
    protected $description = 'Verifica o status atual de uma credencial';

    public function handle()
    {
        $credencialId = $this->argument('credencial_id');
        
        $this->info('=== VERIFICANDO STATUS DA CREDENCIAL ===');
        
        $credencial = Credencial::find($credencialId);
        if (!$credencial) {
            $this->error("❌ Credencial {$credencialId} não encontrada!");
            return 1;
        }
        
        $this->info("📋 Credencial: {$credencial->nome} (ID: {$credencial->id})");
        $this->info("   Status: " . ($credencial->ativo ? 'Ativo' : 'Inativo'));
        $this->info("   Data expiração: {$credencial->data_expiracao}");
        $this->info("   Plano: {$credencial->plano}");
        $this->info("   Isenta: " . ($credencial->isenta ? 'Sim' : 'Não'));
        
        // Verificar se está expirada
        $expirada = now()->gt($credencial->data_expiracao);
        $this->info("   Expirada: " . ($expirada ? 'Sim' : 'Não'));
        
        // Verificar se pode ser ativada
        if (!$credencial->ativo) {
            $this->info("   Pode ser ativada: Sim");
            
            // Calcular nova data de expiração
            $diasPlano = [
                'mensal' => 30,
                'semestral' => 180,
                'anual' => 365,
                'teste' => 1,
            ];
            
            $dias = $diasPlano[$credencial->plano] ?? 30;
            
            $dataBase = $credencial->data_expiracao && now()->lt($credencial->data_expiracao)
                ? \Carbon\Carbon::parse($credencial->data_expiracao)
                : now();
            
            $novaDataExpiracao = $dataBase->copy()->addDays($dias);
            
            $this->info("   Dias contratados: {$dias}");
            $this->info("   Nova data de expiração seria: " . $novaDataExpiracao->format('Y-m-d H:i:s'));
        }
        
        return 0;
    }
} 