<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Credencial;
use App\Models\User;

class CredencialAtivaMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        Log::info('=== CredencialAtivaMiddleware executado ===', [
            'url' => $request->url(),
            'method' => $request->method(),
            'route_name' => $request->route() ? $request->route()->getName() : 'N/A',
            'session_id' => session()->getId(),
            'user_authenticated' => auth()->check() ? 'sim' : 'não'
        ]);

        if (!auth()->check()) {
            return $next($request);
        }

        $user = auth()->user();
        Log::info('Usuário no middleware', [
            'user_exists' => $user ? 'sim' : 'não',
            'user_id' => $user ? $user->id : 'N/A'
        ]);

        if (!$user) {
            return $next($request);
        }

        // Buscar credencial através da relação do usuário
        $credencial = $user->credencial;
        
        Log::info('Credencial encontrada', [
            'credencial_id' => $credencial ? $credencial->id : 'N/A',
            'credencial_nome' => $credencial ? $credencial->nome : 'N/A',
            'ativo' => $credencial ? $credencial->ativo : 'N/A',
            'data_expiracao' => $credencial ? $credencial->data_expiracao : 'N/A',
            'plano' => $credencial ? $credencial->plano : 'N/A',
            'isenta' => $credencial ? $credencial->isenta : 'N/A'
        ]);

        if (!$credencial) {
            return $next($request);
        }

        // VERIFICAÇÃO AUTOMÁTICA DE PAGAMENTO
        if (!$credencial->ativo) {
            Log::info('Credencial inativa - verificando pagamentos automaticamente', [
                'credencial_id' => $credencial->id
            ]);
            
            $pagamentoAprovado = $this->verificarPagamentoAprovado($credencial->id);
            
            if ($pagamentoAprovado) {
                Log::info('🎉 PAGAMENTO APROVADO ENCONTRADO NO MIDDLEWARE!', [
                    'credencial_id' => $credencial->id,
                    'payment_id' => $pagamentoAprovado['id'],
                    'amount' => $pagamentoAprovado['transaction_amount']
                ]);
                
                // Ativar credencial
                $amount = $pagamentoAprovado['transaction_amount'];
                $this->ativarCredencialPorValor($credencial, $amount);
                
                // Recarregar a credencial
                $credencial->refresh();
            }
        }

        // Verificar se é credencial isenta
        $isCredencialIsenta = in_array($credencial->credencial, ['Loja1', 'Futuro']);
        
        Log::info('Verificação de credencial isenta', [
            'credencial_nome' => $credencial->nome,
            'isCredencialIsenta' => $isCredencialIsenta,
            'ativo' => $credencial->ativo
        ]);

        if ($isCredencialIsenta) {
            Log::info('CredencialAtivaMiddleware: permitindo acesso normal (credencial isenta)');
            return $next($request);
        }

        if (!$credencial->ativo) {
            Log::info('Credencial não isenta e não ativa - redirecionando para renovação');
            return redirect()->route('credenciais.renovar', $credencial->id);
        }

        Log::info('CredencialAtivaMiddleware: permitindo acesso normal');
        return $next($request);
    }

    private function verificarPagamentoAprovado($credencialId)
    {
        try {
            $url = "https://api.mercadopago.com/v1/payments/search";
            $params = [
                'external_reference' => $credencialId,
                'sort' => 'date_created',
                'criteria' => 'desc'
            ];
            
            $queryString = http_build_query($params);
            $fullUrl = $url . '?' . $queryString;
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $fullUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . config('mercadopago.access_token'),
                'Content-Type: application/json'
            ]);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode === 200) {
                $data = json_decode($response, true);
                $pagamentos = $data['results'] ?? [];
                
                foreach ($pagamentos as $pagamento) {
                    if ($pagamento['status'] === 'approved') {
                        return $pagamento;
                    }
                }
            }
            
        } catch (\Exception $e) {
            Log::error('Erro ao verificar pagamento no middleware', [
                'credencial_id' => $credencialId,
                'error' => $e->getMessage()
            ]);
        }
        
        return null;
    }

    private function ativarCredencialPorValor($credencial, $amount)
    {
        Log::info('Ativando credencial por valor no middleware', [
            'credencial_id' => $credencial->id,
            'amount' => $amount
        ]);

        // Determinar plano baseado no valor
        $plano = 'teste';
        if ($amount == 0.50) $plano = 'teste';
        elseif ($amount == 29.90) $plano = 'mensal';
        elseif ($amount == 149.90) $plano = 'semestral';
        elseif ($amount == 299.90) $plano = 'anual';
        
        // Calcular nova data de expiração
        $diasPlano = [
            'mensal' => 30,
            'semestral' => 180,
            'anual' => 365,
            'teste' => 1,
        ];
        
        $dias = $diasPlano[$plano] ?? 1;
        $novaDataExpiracao = now()->addDays($dias);
        
        // Atualizar credencial
        $credencial->update([
            'ativo' => true,
            'data_expiracao' => $novaDataExpiracao,
            'plano' => $plano,
            'isenta' => false,
        ]);
        
        Log::info('Credencial ativada por valor no middleware', [
            'credencial_id' => $credencial->id,
            'plano' => $plano,
            'nova_data_expiracao' => $novaDataExpiracao,
            'dias_adicionados' => $dias
        ]);
    }
} 