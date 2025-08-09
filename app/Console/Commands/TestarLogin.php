<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TestarLogin extends Command
{
    protected $signature = 'testar:login {credencial} {usuario} {password}';
    protected $description = 'Testa o processo de login';

    public function handle()
    {
        $credencial = $this->argument('credencial');
        $usuario = $this->argument('usuario');
        $password = $this->argument('password');
        
        $this->info("=== TESTE DE LOGIN ===");
        $this->info("Credencial: {$credencial}");
        $this->info("Usuário: {$usuario}");
        $this->info("Senha: " . str_repeat('*', strlen($password)));
        
        // 1. Verificar se a credencial existe
        $this->info("\n1. Verificando credencial:");
        try {
            $credencialModel = \App\Models\Credencial::where('credencial', $credencial)->first();
            if ($credencialModel) {
                $this->info("✅ Credencial encontrada:");
                $this->info("   ID: {$credencialModel->id}");
                $this->info("   Nome: {$credencialModel->nome}");
                $this->info("   Ativo: " . ($credencialModel->ativo ? 'Sim' : 'Não'));
                $this->info("   Data Expiração: {$credencialModel->data_expiracao}");
                $this->info("   Plano: {$credencialModel->plano}");
                $this->info("   Isenta: " . ($credencialModel->isenta ? 'Sim' : 'Não'));
            } else {
                $this->error("❌ Credencial não encontrada");
                return 1;
            }
        } catch (\Exception $e) {
            $this->error("❌ Erro ao verificar credencial: " . $e->getMessage());
            return 1;
        }
        
        // 2. Verificar se o usuário existe
        $this->info("\n2. Verificando usuário:");
        try {
            $user = \App\Models\User::where('usuario', $usuario)
                                   ->where('credencial_id', $credencialModel->id)
                                   ->first();
            if ($user) {
                $this->info("✅ Usuário encontrado:");
                $this->info("   ID: {$user->id}");
                $this->info("   Nome: {$user->nome}");
                $this->info("   Ativo: " . ($user->ativo ? 'Sim' : 'Não'));
                $this->info("   Admin: " . ($user->is_admin ? 'Sim' : 'Não'));
            } else {
                $this->error("❌ Usuário não encontrado");
                return 1;
            }
        } catch (\Exception $e) {
            $this->error("❌ Erro ao verificar usuário: " . $e->getMessage());
            return 1;
        }
        
        // 3. Verificar se a senha está correta
        $this->info("\n3. Verificando senha:");
        try {
            if (\Illuminate\Support\Facades\Hash::check($password, $user->password)) {
                $this->info("✅ Senha correta");
            } else {
                $this->error("❌ Senha incorreta");
                return 1;
            }
        } catch (\Exception $e) {
            $this->error("❌ Erro ao verificar senha: " . $e->getMessage());
            return 1;
        }
        
        // 4. Simular o processo de login
        $this->info("\n4. Simulando login:");
        try {
            // Criar uma requisição simulada
            $request = Request::create('/login', 'POST', [
                'credencial' => $credencial,
                'usuario' => $usuario,
                'password' => $password,
                '_token' => csrf_token()
            ]);
            
            $this->info("✅ Requisição criada");
            $this->info("   URL: {$request->url()}");
            $this->info("   Método: {$request->method()}");
            $this->info("   CSRF Token: {$request->input('_token')}");
            
            // Verificar se o middleware CSRF seria executado
            $this->info("\n5. Verificando middleware CSRF:");
            $kernel = app(\Illuminate\Contracts\Http\Kernel::class);
            $reflection = new \ReflectionClass($kernel);
            if ($reflection->hasProperty('middlewareGroups')) {
                $property = $reflection->getProperty('middlewareGroups');
                $property->setAccessible(true);
                $groups = $property->getValue($kernel);
                
                if (isset($groups['web'])) {
                    $this->info("✅ Grupo 'web' encontrado com " . count($groups['web']) . " middlewares");
                    foreach ($groups['web'] as $index => $middleware) {
                        $this->line("   " . ($index + 1) . ". " . $middleware);
                        if (strpos($middleware, 'VerifyCsrfToken') !== false) {
                            $this->info("   ✅ CSRF Middleware encontrado na posição " . ($index + 1));
                        }
                    }
                }
            }
            
            // 6. Verificar se a credencial está ativa
            $this->info("\n6. Verificando status da credencial:");
            if ($credencialModel->ativo) {
                $this->info("✅ Credencial está ativa");
            } else {
                $this->warn("⚠️ Credencial está inativa - usuário será redirecionado para renovação");
            }
            
            // 7. Verificar se é isenta
            if (in_array($credencialModel->credencial, ['Loja1', 'Futuro'])) {
                $this->info("✅ Credencial é isenta (Loja1/Futuro)");
            } else {
                $this->info("ℹ️ Credencial não é isenta");
            }
            
            $this->info("\n=== LOGIN SIMULADO COM SUCESSO ===");
            $this->info("O login deve funcionar corretamente!");
            
        } catch (\Exception $e) {
            $this->error("❌ Erro ao simular login: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
} 