<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Credencial;
use App\Services\MercadoPagoService;
use Carbon\Carbon;

class WebhookController extends Controller
{
    public function mercadopago(Request $request)
    {
        Log::info('=== WEBHOOK MERCADO PAGO RECEBIDO ===', [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'headers' => $request->headers->all(),
            'body' => $request->all(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        try {
            $data = $request->all();
            
            // Verificar se é um webhook de pagamento ou merchant_order
            if ((isset($data['type']) && $data['type'] === 'payment') || (isset($data['topic']) && $data['topic'] === 'merchant_order')) {
                
                $paymentId = null;
                $merchantOrderId = null;
                
                // Se for webhook de payment direto
                if (isset($data['type']) && $data['type'] === 'payment') {
                    $paymentId = $data['data']['id'] ?? null;
                    Log::info('Webhook de payment recebido', ['payment_id' => $paymentId]);
                }
                
                // Se for webhook de merchant_order, buscar os payments
                if (isset($data['topic']) && $data['topic'] === 'merchant_order') {
                    $merchantOrderId = isset($data['resource']) ? basename($data['resource']) : ($data['id'] ?? null);
                    Log::info('Webhook de merchant_order recebido', ['merchant_order_id' => $merchantOrderId]);
                    
                    if ($merchantOrderId) {
                        // Buscar a merchant order para obter os payments
                        $mpService = new MercadoPagoService();
                        $merchantOrder = $mpService->getMerchantOrder($merchantOrderId);
                        
                        if ($merchantOrder && isset($merchantOrder->payments) && count($merchantOrder->payments) > 0) {
                            // O payments pode ser array ou objeto, vamos tratar ambos
                            $payments = $merchantOrder->payments;
                            $paymentId = null;
                            
                            if (is_array($payments) && count($payments) > 0) {
                                $paymentId = $payments[0]['id'] ?? null;
                            } else if (is_object($payments) && count($payments) > 0) {
                                $paymentId = $payments[0]->id ?? null;
                            }
                            
                            Log::info('Payment encontrado na merchant_order', [
                                'payment_id' => $paymentId,
                                'payments_type' => gettype($payments),
                                'payments_count' => count($payments),
                                'first_payment_structure' => is_array($payments) && count($payments) > 0 ? $payments[0] : 'N/A'
                            ]);
                        } else {
                            Log::warning('Merchant order sem payments válidos', [
                                'merchant_order_id' => $merchantOrderId,
                                'has_payments' => isset($merchantOrder->payments),
                                'payments_count' => isset($merchantOrder->payments) ? count($merchantOrder->payments) : 0,
                                'merchant_order_structure' => $merchantOrder
                            ]);
                        }
                    }
                }
                
                if ($paymentId) {
                    Log::info('Processando webhook de pagamento', [
                        'payment_id' => $paymentId,
                        'type' => $data['type'] ?? 'merchant_order',
                        'topic' => $data['topic'] ?? 'payment'
                    ]);
                    
                    // Buscar informações do pagamento
                    $mpService = new MercadoPagoService();
                    $payment = $mpService->getPayment($paymentId);
                    
                    if ($payment) {
                        $externalReference = $payment->external_reference;
                        $status = $payment->status;
                        $amount = $payment->transaction_amount;
                        
                        Log::info('Dados do pagamento obtidos', [
                            'payment_id' => $paymentId,
                            'external_reference' => $externalReference,
                            'status' => $status,
                            'amount' => $amount
                        ]);
                        
                        // Buscar credencial
                        $credencial = Credencial::find($externalReference);
                        
                        if ($credencial) {
                            Log::info('Credencial encontrada', [
                                'credencial_id' => $credencial->id,
                                'credencial_nome' => $credencial->nome,
                                'status_atual' => $credencial->ativo
                            ]);
                            
                            // Se o pagamento foi aprovado, ativar a credencial
                            if ($status === 'approved' && !$credencial->ativo) {
                                Log::info('Pagamento aprovado - ativando credencial', [
                                    'credencial_id' => $credencial->id,
                                    'payment_id' => $paymentId
                                ]);
                                
                                // Determinar plano baseado no valor
                                $plano = $this->determinarPlano($amount);
                                
                                // Calcular nova data de expiração
                                $diasPlano = [
                                    'mensal' => 30,
                                    'semestral' => 180,
                                    'anual' => 365,
                                    'teste' => 1,
                                ];
                                
                                $dias = $diasPlano[$plano] ?? 30;
                                $novaDataExpiracao = now()->addDays($dias);
                                
                                // Ativar a credencial
                                $credencial->update([
                                    'ativo' => true,
                                    'data_expiracao' => $novaDataExpiracao,
                                    'plano' => $plano,
                                    'isenta' => false,
                                ]);
                                
                                Log::info('Credencial ativada com sucesso via webhook', [
                                    'credencial_id' => $credencial->id,
                                    'plano' => $plano,
                                    'nova_expiracao' => $novaDataExpiracao,
                                    'dias_adicionados' => $dias
                                ]);
                                
                                // Retornar sucesso
                                return response()->json([
                                    'success' => true,
                                    'message' => 'Credencial ativada com sucesso',
                                    'credencial_id' => $credencial->id,
                                    'plano' => $plano
                                ], 200);
                            } else {
                                Log::info('Pagamento não aprovado ou credencial já ativa', [
                                    'status' => $status,
                                    'credencial_ativa' => $credencial->ativo
                                ]);
                            }
                        } else {
                            Log::warning('Credencial não encontrada', [
                                'external_reference' => $externalReference
                            ]);
                        }
                    } else {
                        Log::error('Erro ao obter dados do pagamento', [
                            'payment_id' => $paymentId
                        ]);
                    }
                }
            }
            
            // Retornar sucesso para qualquer webhook recebido
            return response()->json(['success' => true], 200);
            
        } catch (\Exception $e) {
            Log::error('Erro no webhook do Mercado Pago', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all()
            ]);
            
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    private function determinarPlano($valor)
    {
        if ($valor == 0.50) return 'teste';
        if ($valor == 29.90) return 'mensal';
        if ($valor == 149.90) return 'semestral';
        if ($valor == 299.90) return 'anual';
        
        return 'teste'; // Padrão
    }
} 