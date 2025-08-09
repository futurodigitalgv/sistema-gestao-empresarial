<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Credencial;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class TestarMiddlewareCredencial extends Command
{
    protected $signature = 'testar:middleware-credencial {credencial_id}';
    protected $description = 'Testa o middleware de credencial ativa';

    public function handle()
    {
        $credencialId = $this->argument('credencial_id');
        
        $this->info('=== TESTANDO MIDDLEWARE DE CREDENCIAL ===');
        
        $credencial = Credencial::find($credencialId);
        if (!$credencial) {
            $this->error("❌ Credencial {$credencialId} não encontrada!");
            return 1;
        }
        
        $this->info("📋 Credencial: {$credencial->nome} (ID: {$credencial->id})");
        $this->info("   Status: " . ($credencial->ativo ? 'Ativo' : 'Inativo'));
        $this->info("   Data expiração: {$credencial->data_expiracao}");
        $this->info("   Plano: {$credencial->plano}");
        $this->info("   Nome: {$credencial->credencial}");
        
        // Verificar se é isenta
        $isCredencialIsenta = in_array($credencial->credencial, ['Loja1', 'Futuro']);
        $this->info("   Isenta: " . ($isCredencialIsenta ? 'Sim' : 'Não'));
        
        // Verificar se expirou
        $expirada = false;
        if ($credencial->data_expiracao) {
            $expiracao = \Carbon\Carbon::parse($credencial->data_expiracao);
            $hoje = \Carbon\Carbon::now();
            $expirada = $hoje->gt($expiracao);
            $this->info("   Expirada: " . ($expirada ? 'Sim' : 'Não'));
        }
        
        $this->info('');
        $this->info('🔍 ANÁLISE DO MIDDLEWARE:');
        
        // Simular o que o middleware faria
        if ($isCredencialIsenta) {
            $this->info("   • Credencial é isenta (Loja1/Futuro)");
            
            if (!$credencial->ativo) {
                $this->error("   ❌ CREDENCIAL ISENTA MAS NÃO ATIVA - DEVERIA REDIRECIONAR PARA RENOVAÇÃO");
            } elseif ($expirada) {
                $this->error("   ❌ CREDENCIAL ISENTA MAS EXPIRADA - DEVERIA REDIRECIONAR PARA RENOVAÇÃO");
            } else {
                $this->info("   ✅ CREDENCIAL ISENTA, ATIVA E NÃO EXPIRADA - ACESSO PERMITIDO");
            }
        } else {
            $this->info("   • Credencial NÃO é isenta");
            
            if (!$credencial->ativo) {
                $this->error("   ❌ CREDENCIAL NÃO ATIVA - DEVERIA REDIRECIONAR PARA RENOVAÇÃO");
            } elseif ($expirada) {
                $this->error("   ❌ CREDENCIAL EXPIRADA - DEVERIA REDIRECIONAR PARA RENOVAÇÃO");
            } else {
                $this->info("   ✅ CREDENCIAL ATIVA E NÃO EXPIRADA - ACESSO PERMITIDO");
            }
        }
        
        $this->info('');
        $this->info('📝 COMANDOS PARA CORRIGIR:');
        
        if (!$credencial->ativo || $expirada) {
            $this->info("   • php artisan testar:ativacao-credencial {$credencialId} - Para ativar");
            $this->info("   • Acesse: https://minhagestaopro.com/credenciais/{$credencialId}/renovar");
        }
        
        $this->info('');
        $this->info('🎯 RESULTADO ESPERADO:');
        $this->info("   • Credencial inativa/expirada → Redirecionamento para renovação");
        $this->info("   • Credencial ativa/não expirada → Acesso ao dashboard");
        
        return 0;
    }
} 