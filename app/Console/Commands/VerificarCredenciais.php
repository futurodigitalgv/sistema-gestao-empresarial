<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class VerificarCredenciais extends Command
{
    protected $signature = 'verificar:credenciais';
    protected $description = 'Verifica o status de todas as credenciais';

    public function handle()
    {
        $this->info("=== VERIFICAÇÃO DE CREDENCIAIS ===");
        
        try {
            $credenciais = \App\Models\Credencial::all();
            
            $this->info("Total de credenciais: " . count($credenciais));
            $this->info("");
            
            foreach ($credenciais as $credencial) {
                $isIsenta = in_array($credencial->credencial, ['Loja1', 'Futuro']);
                $status = $credencial->ativo ? '✅ ATIVA' : '❌ INATIVA';
                $tipo = $isIsenta ? '🆓 ISENTA' : '💰 PAGA';
                
                $this->info("ID: {$credencial->id} | {$status} | {$tipo}");
                $this->info("   Credencial: {$credencial->credencial}");
                $this->info("   Nome: {$credencial->nome}");
                $this->info("   Ativo: " . ($credencial->ativo ? 'Sim' : 'Não'));
                $this->info("   Plano: {$credencial->plano}");
                $this->info("   Data Expiração: {$credencial->data_expiracao}");
                $this->info("   Isenta (DB): " . ($credencial->isenta ? 'Sim' : 'Não'));
                $this->info("   Isenta (Lógica): " . ($isIsenta ? 'Sim' : 'Não'));
                
                // Verificar se há usuários
                $usuarios = \App\Models\User::where('credencial_id', $credencial->id)->get();
                $this->info("   Usuários: " . count($usuarios));
                foreach ($usuarios as $usuario) {
                    $this->info("     - {$usuario->usuario} ({$usuario->nome}) - " . ($usuario->ativo ? 'Ativo' : 'Inativo'));
                }
                
                $this->info("");
            }
            
            // Verificar especificamente as credenciais problemáticas
            $this->info("=== VERIFICAÇÃO ESPECÍFICA ===");
            
            // Teste10
            $teste10 = \App\Models\Credencial::where('credencial', 'Teste10')->first();
            if ($teste10) {
                $this->info("Teste10:");
                $this->info("   Ativo: " . ($teste10->ativo ? 'Sim' : 'Não'));
                $this->info("   Isenta: " . (in_array($teste10->credencial, ['Loja1', 'Futuro']) ? 'Sim' : 'Não'));
                $this->info("   Comportamento esperado: " . ($teste10->ativo ? 'Acesso normal' : 'Redirecionar para renovação'));
            }
            
            // Futuro
            $futuro = \App\Models\Credencial::where('credencial', 'Futuro')->first();
            if ($futuro) {
                $this->info("Futuro:");
                $this->info("   Ativo: " . ($futuro->ativo ? 'Sim' : 'Não'));
                $this->info("   Isenta: " . (in_array($futuro->credencial, ['Loja1', 'Futuro']) ? 'Sim' : 'Não'));
                $this->info("   Comportamento esperado: Acesso normal (sempre isenta)");
            }
            
            // Loja1
            $loja1 = \App\Models\Credencial::where('credencial', 'Loja1')->first();
            if ($loja1) {
                $this->info("Loja1:");
                $this->info("   Ativo: " . ($loja1->ativo ? 'Sim' : 'Não'));
                $this->info("   Isenta: " . (in_array($loja1->credencial, ['Loja1', 'Futuro']) ? 'Sim' : 'Não'));
                $this->info("   Comportamento esperado: Acesso normal (sempre isenta)");
            }
            
        } catch (\Exception $e) {
            $this->error("❌ Erro ao verificar credenciais: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
} 