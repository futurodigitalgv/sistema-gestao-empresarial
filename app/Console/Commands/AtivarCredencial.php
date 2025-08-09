<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class AtivarCredencial extends Command
{
    protected $signature = 'ativar:credencial {credencial} {--desativar}';
    protected $description = 'Ativa ou desativa uma credencial para teste';

    public function handle()
    {
        $credencialNome = $this->argument('credencial');
        $desativar = $this->option('desativar');
        
        $this->info("=== ATIVAÇÃO/DESATIVAÇÃO DE CREDENCIAL ===");
        $this->info("Credencial: {$credencialNome}");
        $this->info("Ação: " . ($desativar ? 'Desativar' : 'Ativar'));
        
        try {
            $credencial = \App\Models\Credencial::where('credencial', $credencialNome)->first();
            
            if (!$credencial) {
                $this->error("❌ Credencial '{$credencialNome}' não encontrada");
                return 1;
            }
            
            $this->info("Credencial encontrada:");
            $this->info("   ID: {$credencial->id}");
            $this->info("   Nome: {$credencial->nome}");
            $this->info("   Status atual: " . ($credencial->ativo ? 'Ativa' : 'Inativa'));
            
            // Verificar se é isenta
            $isIsenta = in_array($credencial->credencial, ['Loja1', 'Futuro']);
            if ($isIsenta) {
                $this->warn("⚠️ Esta credencial é isenta (Loja1/Futuro) - sempre terá acesso independente do status");
            }
            
            // Confirmar ação
            if (!$this->confirm("Deseja " . ($desativar ? 'desativar' : 'ativar') . " a credencial '{$credencialNome}'?")) {
                $this->info("Operação cancelada");
                return 0;
            }
            
            // Executar ação
            $credencial->update(['ativo' => !$desativar]);
            
            $this->info("✅ Credencial '{$credencialNome}' " . ($desativar ? 'desativada' : 'ativada') . " com sucesso!");
            $this->info("   Novo status: " . ($credencial->ativo ? 'Ativa' : 'Inativa'));
            
            if ($isIsenta) {
                $this->info("ℹ️ Como é isenta, continuará tendo acesso normal ao sistema");
            } else {
                if ($desativar) {
                    $this->info("ℹ️ Agora será redirecionada para tela de renovação");
                } else {
                    $this->info("ℹ️ Agora terá acesso normal ao sistema");
                }
            }
            
        } catch (\Exception $e) {
            $this->error("❌ Erro ao alterar credencial: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
} 