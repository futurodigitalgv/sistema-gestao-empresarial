<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Credencial;
use Illuminate\Support\Facades\Log;

class ProcessarPagamentosPendentes extends Command
{
    protected $signature = 'processar:pagamentos-pendentes {credencial_id?}';
    protected $description = 'Processa pagamentos pendentes e ativa credenciais';

    public function handle()
    {
        $credencialId = $this->argument('credencial_id');
        
        $this->info('=== PROCESSANDO PAGAMENTOS PENDENTES ===');
        
        if ($credencialId) {
            // Processar credencial específica
            $this->processarCredencial($credencialId);
        } else {
            // Processar todas as credenciais inativas
            $credenciais = Credencial::where('ativo', false)->get();
            
            $this->info("Encontradas " . $credenciais->count() . " credenciais inativas");
            
            foreach ($credenciais as $credencial) {
                $this->processarCredencial($credencial->id);
            }
        }
        
        return 0;
    }
    
    private function processarCredencial($credencialId)
    {
        $credencial = Credencial::find($credencialId);
        
        if (!$credencial) {
            $this->error("❌ Credencial {$credencialId} não encontrada!");
            return;
        }
        
        $this->info("📋 Processando credencial: {$credencial->nome} (ID: {$credencial->id})");
        $this->info("   Status atual: " . ($credencial->ativo ? 'Ativo' : 'Inativo'));
        $this->info("   Data expiração: {$credencial->data_expiracao}");
        $this->info("   Plano: {$credencial->plano}");
        
        // Simular ativação da credencial
        $diasPlano = [
            'mensal' => 30,
            'semestral' => 180,
            'anual' => 365,
            'teste' => 1,
        ];
        
        $dias = $diasPlano[$credencial->plano] ?? 30;
        
        // Calcular nova data de expiração
        $dataBase = $credencial->data_expiracao && now()->lt($credencial->data_expiracao)
            ? \Carbon\Carbon::parse($credencial->data_expiracao)
            : now();
        
        $novaDataExpiracao = $dataBase->copy()->addDays($dias);
        
        $this->info("   Dias contratados: {$dias}");
        $this->info("   Data base: " . $dataBase->format('Y-m-d H:i:s'));
        $this->info("   Nova data expiração: " . $novaDataExpiracao->format('Y-m-d H:i:s'));
        
        // Ativar a credencial
        $credencial->update([
            'ativo' => true,
            'data_expiracao' => $novaDataExpiracao,
            'isenta' => false,
        ]);
        
        $this->info("✅ Credencial ativada com sucesso!");
        
        Log::info('Credencial ativada manualmente', [
            'credencial_id' => $credencial->id,
            'credencial_nome' => $credencial->nome,
            'nova_data_expiracao' => $novaDataExpiracao->format('Y-m-d H:i:s'),
            'plano' => $credencial->plano,
            'dias_adicionados' => $dias
        ]);
    }
} 