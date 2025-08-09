<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Credencial;
use Illuminate\Support\Facades\DB;

class AtivarCredencial10Agora extends Command
{
    protected $signature = 'credencial:ativar-10-agora';
    protected $description = 'Ativa a credencial 10 agora mesmo baseado nos pagamentos recebidos';

    public function handle()
    {
        $this->info("=== ATIVANDO CREDENCIAL 10 AGORA ===");
        
        try {
            // Buscar credencial 10
            $credencial = Credencial::find(10);
            
            if (!$credencial) {
                $this->error("Credencial 10 não encontrada!");
                return 1;
            }
            
            $this->info("Credencial encontrada:");
            $this->info("- ID: {$credencial->id}");
            $this->info("- Nome: {$credencial->nome}");
            $this->info("- Status atual: " . ($credencial->ativo ? 'Ativo' : 'Inativo'));
            $this->info("- Data atual: {$credencial->data_expiracao}");
            $this->info("- Plano atual: {$credencial->plano}");
            
            if ($credencial->ativo) {
                $this->warn("Credencial já está ativa!");
                return 0;
            }
            
            // Determinar plano (teste = R$ 0,50)
            $plano = 'teste';
            $dias = 1;
            $novaDataExpiracao = now()->addDays($dias)->format('Y-m-d');
            
            $this->info("Dados da ativação:");
            $this->info("- Plano: {$plano}");
            $this->info("- Dias: {$dias}");
            $this->info("- Nova data: {$novaDataExpiracao}");
            
            if ($this->confirm("Confirma a ativação da credencial 10?")) {
                
                // Atualizar credencial
                $result = DB::table('credenciais')
                    ->where('id', 10)
                    ->update([
                        'ativo' => 1,
                        'data_expiracao' => $novaDataExpiracao,
                        'plano' => $plano,
                        'isenta' => 0,
                        'updated_at' => now()
                    ]);
                
                if ($result) {
                    $this->info("🎉 CREDENCIAL 10 ATIVADA COM SUCESSO!");
                    $this->info("- Status: Ativo");
                    $this->info("- Plano: {$plano}");
                    $this->info("- Válida até: {$novaDataExpiracao}");
                    
                    // Verificar se foi ativada
                    $credencialAtualizada = Credencial::find(10);
                    $this->info("Verificação final:");
                    $this->info("- Ativo: " . ($credencialAtualizada->ativo ? 'SIM' : 'NÃO'));
                    $this->info("- Data: {$credencialAtualizada->data_expiracao}");
                    
                    return 0;
                } else {
                    $this->error("❌ Falha ao atualizar credencial no banco");
                    return 1;
                }
            } else {
                $this->info("Operação cancelada.");
                return 0;
            }
            
        } catch (\Exception $e) {
            $this->error("❌ Erro: " . $e->getMessage());
            return 1;
        }
    }
}