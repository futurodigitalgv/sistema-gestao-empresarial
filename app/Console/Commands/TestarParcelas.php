<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestarParcelas extends Command
{
    protected $signature = 'testar:parcelas {venda_id}';
    protected $description = 'Testa o cálculo de parcelas de uma venda/orçamento';

    public function handle()
    {
        $vendaId = $this->argument('venda_id');
        
        $this->info("=== TESTE DE PARCELAS ===");
        $this->info("Venda ID: {$vendaId}");
        
        try {
            $venda = \App\Models\Venda::with(['itens.produto', 'cliente'])->find($vendaId);
            
            if (!$venda) {
                $this->error("❌ Venda não encontrada");
                return 1;
            }
            
            $this->info("✅ Venda encontrada:");
            $this->info("   Tipo: {$venda->tipo}");
            $this->info("   Cliente: " . ($venda->cliente->nome ?? 'Não informado'));
            $this->info("   Valor Total: R$ " . number_format($venda->valor_total, 2, ',', '.'));
            
            // Verificar dados de pagamento
            $this->info("\n=== DADOS DE PAGAMENTO ===");
            $this->info("Tipo de Pagamento: {$venda->tipo_pagamento}");
            $this->info("Parcelas: {$venda->parcelas}");
            
            // Calcular valor por parcela
            if ($venda->parcelas > 1) {
                $valorParcela = $venda->valor_total / $venda->parcelas;
                $this->info("Valor por Parcela: R$ " . number_format($valorParcela, 2, ',', '.'));
                $this->info("Formatação: {$venda->parcelas}x de R$ " . number_format($valorParcela, 2, ',', '.'));
                
                // Verificar se o valor total bate
                $totalCalculado = $valorParcela * $venda->parcelas;
                if (abs($totalCalculado - $venda->valor_total) < 0.01) {
                    $this->info("✅ Cálculo de parcelas correto!");
                } else {
                    $this->warn("⚠️ Diferença no cálculo: Calculado = R$ " . number_format($totalCalculado, 2, ',', '.') . " vs Total = R$ " . number_format($venda->valor_total, 2, ',', '.'));
                }
                
                // Mostrar exemplo de como ficará no PDF
                $this->info("\n=== EXEMPLO NO PDF ===");
                if ($venda->tipo_pagamento === 'boleto') {
                    $this->info("Tipo de Pagamento: Boleto em {$venda->parcelas}x");
                    $this->info("Valor por Parcela: {$venda->parcelas}x de R$ " . number_format($valorParcela, 2, ',', '.'));
                } elseif ($venda->tipo_pagamento === 'cartao_credito') {
                    $this->info("Tipo de Pagamento: Cartão de Crédito em {$venda->parcelas}x");
                    $this->info("Valor por Parcela: {$venda->parcelas}x de R$ " . number_format($valorParcela, 2, ',', '.'));
                }
            } else {
                $this->info("ℹ️ Pagamento à vista (1 parcela)");
            }
            
            // Verificar se há parcelas criadas no banco
            if ($venda->tipo_pagamento === 'boleto' && $venda->parcelas > 1) {
                $parcelas = \App\Models\Parcela::where('venda_id', $venda->id)->get();
                $this->info("\n=== PARCELAS NO BANCO ===");
                $this->info("Parcelas encontradas: " . count($parcelas));
                
                foreach ($parcelas as $parcela) {
                    $this->info("   Parcela {$parcela->numero_parcela}: R$ " . number_format($parcela->valor_parcela, 2, ',', '.') . " - Vencimento: " . $parcela->data_vencimento . " - Status: {$parcela->status}");
                }
            }
            
        } catch (\Exception $e) {
            $this->error("❌ Erro ao testar parcelas: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
} 