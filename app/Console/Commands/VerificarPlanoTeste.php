<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Credencial;

class VerificarPlanoTeste extends Command
{
    protected $signature = 'verificar:plano-teste {credencial_id}';
    protected $description = 'Verifica detalhes do plano de teste';

    public function handle()
    {
        $credencialId = $this->argument('credencial_id');
        
        $this->info('=== VERIFICANDO PLANO DE TESTE ===');
        
        $credencial = Credencial::find($credencialId);
        if (!$credencial) {
            $this->error("❌ Credencial {$credencialId} não encontrada!");
            return 1;
        }
        
        $this->info("📋 Credencial: {$credencial->nome} (ID: {$credencial->id})");
        $this->info("   Plano: {$credencial->plano}");
        $this->info("   Status: " . ($credencial->ativo ? 'Ativo' : 'Inativo'));
        $this->info("   Data expiração: {$credencial->data_expiracao}");
        $this->info("   Isenta: " . ($credencial->isenta ? 'Sim' : 'Não'));
        
        // Verificar configuração do plano teste
        $diasPlano = [
            'mensal' => 30,
            'semestral' => 180,
            'anual' => 365,
            'teste' => 1,
        ];
        
        $dias = $diasPlano[$credencial->plano] ?? 30;
        
        $this->info("   Dias contratados para plano '{$credencial->plano}': {$dias}");
        
        // Calcular nova data de expiração
        $dataBase = $credencial->data_expiracao && now()->lt($credencial->data_expiracao)
            ? \Carbon\Carbon::parse($credencial->data_expiracao)
            : now();
        
        $novaDataExpiracao = $dataBase->copy()->addDays($dias);
        
        $this->info("   Data base para cálculo: " . $dataBase->format('Y-m-d H:i:s'));
        $this->info("   Nova data de expiração seria: " . $novaDataExpiracao->format('Y-m-d H:i:s'));
        
        // Verificar se a data atual é posterior à expiração
        $expirada = now()->gt($credencial->data_expiracao);
        $this->info("   Credencial expirada: " . ($expirada ? 'Sim' : 'Não'));
        
        return 0;
    }
} 