<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class TestarOrcamento extends Command
{
    protected $signature = 'testar:orcamento {venda_id}';
    protected $description = 'Testa se os dados de um orçamento estão sendo salvos corretamente';

    public function handle()
    {
        $vendaId = $this->argument('venda_id');
        
        $this->info("=== TESTE DE ORÇAMENTO ===");
        $this->info("Venda ID: {$vendaId}");
        
        try {
            $venda = \App\Models\Venda::with(['itens.produto', 'cliente'])->find($vendaId);
            
            if (!$venda) {
                $this->error("❌ Venda não encontrada");
                return 1;
            }
            
            $this->info("✅ Venda encontrada:");
            $this->info("   Tipo: {$venda->tipo}");
            $this->info("   Status: {$venda->status}");
            $this->info("   Cliente: " . ($venda->cliente->nome ?? 'Não informado'));
            $this->info("   Data: {$venda->created_at->format('d/m/Y H:i:s')}");
            
            // Verificar dados de pagamento
            $this->info("\n=== DADOS DE PAGAMENTO ===");
            $this->info("Tipo de Pagamento: {$venda->tipo_pagamento}");
            $this->info("Parcelas: {$venda->parcelas}");
            $this->info("Juros (%): {$venda->juros_percentual}");
            $this->info("Desconto (%): {$venda->desconto_percentual}");
            $this->info("Desconto (R$): {$venda->desconto_valor}");
            $this->info("Valor Total: R$ " . number_format($venda->valor_total, 2, ',', '.'));
            
            // Verificar itens
            $this->info("\n=== ITENS ===");
            foreach ($venda->itens as $item) {
                $this->info("   - {$item->produto->nome}: {$item->quantidade}x R$ " . number_format($item->preco_unitario, 2, ',', '.') . " = R$ " . number_format($item->subtotal, 2, ',', '.'));
            }
            
            // Calcular valores
            $subtotal = $venda->itens->sum('subtotal');
            $descontoPercentual = $venda->desconto_percentual ?? 0;
            $descontoValor = $venda->desconto_valor ?? 0;
            $valorDescontoPercentual = $subtotal * ($descontoPercentual / 100);
            $jurosPercentual = $venda->juros_percentual ?? 0;
            $valorJuros = 0;
            
            if ($venda->tipo_pagamento === 'boleto' && $jurosPercentual > 0) {
                $valorJuros = ($subtotal - $valorDescontoPercentual - $descontoValor) * ($jurosPercentual / 100);
            }
            
            $this->info("\n=== CÁLCULOS ===");
            $this->info("Subtotal: R$ " . number_format($subtotal, 2, ',', '.'));
            if ($descontoPercentual > 0) {
                $this->info("Desconto ({$descontoPercentual}%): - R$ " . number_format($valorDescontoPercentual, 2, ',', '.'));
            }
            if ($descontoValor > 0) {
                $this->info("Desconto (R$): - R$ " . number_format($descontoValor, 2, ',', '.'));
            }
            if ($valorJuros > 0) {
                $this->info("Juros ({$jurosPercentual}%): + R$ " . number_format($valorJuros, 2, ',', '.'));
            }
            $this->info("Total Calculado: R$ " . number_format($venda->valor_total, 2, ',', '.'));
            
            // Verificar se os valores batem
            $totalCalculado = $subtotal - $valorDescontoPercentual - $descontoValor + $valorJuros;
            if (abs($totalCalculado - $venda->valor_total) < 0.01) {
                $this->info("✅ Valores calculados corretamente!");
            } else {
                $this->warn("⚠️ Diferença nos valores: Calculado = R$ " . number_format($totalCalculado, 2, ',', '.') . " vs Salvo = R$ " . number_format($venda->valor_total, 2, ',', '.'));
            }
            
            // Verificar data de validade
            $this->info("\n=== VALIDADE ===");
            if ($venda->data_validade_orcamento) {
                $this->info("Data de Validade: " . $venda->data_validade_orcamento->format('d/m/Y'));
            } else {
                $this->warn("⚠️ Data de validade não definida");
            }
            
            // Verificar se é orçamento
            if ($venda->tipo === 'orcamento') {
                $this->info("\n=== TESTE DE PDF ===");
                $this->info("Para testar o PDF, acesse: /vendas/{$venda->id}/orcamento-pdf");
                $this->info("Ou use o botão 'Gerar Orçamento' na interface");
            }
            
        } catch (\Exception $e) {
            $this->error("❌ Erro ao testar orçamento: " . $e->getMessage());
            return 1;
        }
        
        return 0;
    }
} 