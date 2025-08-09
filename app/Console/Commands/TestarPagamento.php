<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Credencial;
use App\Services\MercadoPagoService;
use Illuminate\Support\Facades\Log;

class TestarPagamento extends Command
{
    protected $signature = 'testar:pagamento {credencial_id}';
    protected $description = 'Testa o sistema de pagamento para uma credencial específica';

    public function handle()
    {
        $credencialId = $this->argument('credencial_id');
        $this->info("=== TESTE DE VERIFICAÇÃO DE PAGAMENTO ===");
        $this->info("Credencial ID: {$credencialId}");
        
        // Verificar configurações
        $accessToken = config('mercadopago.access_token');
        $this->info("Access Token: " . (!empty($accessToken) ? 'Configurado' : 'NÃO CONFIGURADO'));
        
        if (empty($accessToken)) {
            $this->error("❌ Access Token não configurado!");
            return 1;
        }
        
        $credencial = Credencial::find($credencialId);
        if (!$credencial) {
            $this->error("❌ Credencial não encontrada!");
            return 1;
        }
        
        $this->info("Credencial: {$credencial->nome}");
        $this->info("Status atual: " . ($credencial->ativo ? 'Ativo' : 'Inativo'));
        $this->info("Plano: {$credencial->plano}");
        $this->info("Expira em: {$credencial->data_expiracao}");
        
        $this->info("\n🔍 Verificando pagamentos na API...");
        
        try {
            // Usar a mesma lógica do método verificarPagamentoAprovado
            $url = "https://api.mercadopago.com/v1/payments/search";
            $params = [
                'external_reference' => $credencialId,
                'sort' => 'date_created',
                'criteria' => 'desc'
            ];
            
            $queryString = http_build_query($params);
            $fullUrl = $url . '?' . $queryString;
            
            $this->info("URL da API: " . $fullUrl);
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $fullUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $accessToken,
                'Content-Type: application/json'
            ]);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            $this->info("HTTP Code: {$httpCode}");
            
            if ($httpCode === 200) {
                $data = json_decode($response, true);
                $pagamentos = $data['results'] ?? [];
                
                $this->info("Pagamentos encontrados: " . count($pagamentos));
                
                if (count($pagamentos) === 0) {
                    $this->warn("⚠️  Nenhum pagamento encontrado para esta credencial.");
                    return 0;
                }
                
                foreach ($pagamentos as $pagamento) {
                    $this->info("Payment ID: {$pagamento['id']}");
                    $this->info("Status: {$pagamento['status']}");
                    $this->info("Valor: R$ {$pagamento['transaction_amount']}");
                    $this->info("Data: {$pagamento['date_created']}");
                    $this->info("External Reference: {$pagamento['external_reference']}");
                    $this->info("---");
                    
                    if ($pagamento['status'] === 'approved') {
                        $this->info("🎉 PAGAMENTO APROVADO ENCONTRADO!");
                        $this->info("Simulando ativação...");
                        
                        $amount = $pagamento['transaction_amount'];
                        $plano = 'teste';
                        if ($amount == 0.50) $plano = 'teste';
                        elseif ($amount == 29.90) $plano = 'mensal';
                        elseif ($amount == 149.90) $plano = 'semestral';
                        elseif ($amount == 299.90) $plano = 'anual';
                        
                        $this->info("Plano detectado: {$plano}");
                        
                        $diasPlano = [
                            'mensal' => 30, 'semestral' => 180, 'anual' => 365, 'teste' => 1,
                        ];
                        $dias = $diasPlano[$plano] ?? 1;
                        $novaDataExpiracao = now()->addDays($dias);
                        
                        $this->info("Nova data de expiração: {$novaDataExpiracao}");
                        $this->info("Dias adicionados: {$dias}");
                        
                        if ($this->confirm('Deseja ativar a credencial agora?')) {
                            $credencial->update([
                                'ativo' => true,
                                'data_expiracao' => $novaDataExpiracao,
                                'plano' => $plano,
                                'isenta' => false,
                            ]);
                            $this->info("✅ Credencial ativada com sucesso!");
                        }
                        
                        return 0;
                    }
                }
                
                $this->warn("Nenhum pagamento aprovado encontrado.");
                
            } else {
                $this->error("❌ Erro na API: HTTP {$httpCode}");
                $this->error("Resposta: " . $response);
            }
            
        } catch (\Exception $e) {
            $this->error("❌ Erro ao testar pagamento: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
}
