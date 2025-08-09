<?php

// Script para limpar dados de teste
// ATENÇÃO: Este script remove dados de teste. Use com cuidado!

require_once 'vendor/autoload.php';

// Carregar o Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

echo "=== LIMPEZA DE DADOS DE TESTE ===\n";
echo "Este script irá remover dados de teste das vendas e ordens de serviço.\n";
echo "ATENÇÃO: Esta operação não pode ser desfeita!\n\n";

// Confirmar antes de executar
echo "Deseja continuar? (digite 'SIM' para confirmar): ";
$handle = fopen("php://stdin", "r");
$confirmacao = trim(fgets($handle));
fclose($handle);

if (strtoupper($confirmacao) !== 'SIM') {
    echo "Operação cancelada.\n";
    exit;
}

echo "\nIniciando limpeza...\n\n";

try {
    // 1. Limpar vendas de teste
    echo "1. Limpando vendas de teste...\n";
    
    // Identificar vendas de teste (com valores baixos ou descrições suspeitas)
    $vendasTeste = DB::table('vendas')
        ->where(function($query) {
            $query->where('valor_total', '<=', 10.00)  // Vendas com valor baixo
                  ->orWhere('observacoes', 'like', '%teste%')
                  ->orWhere('observacoes', 'like', '%test%')
                  ->orWhere('observacoes', 'like', '%TESTE%')
                  ->orWhere('observacoes', 'like', '%TEST%');
        })
        ->get();
    
    echo "   - Encontradas " . $vendasTeste->count() . " vendas de teste\n";
    
    if ($vendasTeste->count() > 0) {
        // Remover itens das vendas primeiro
        foreach ($vendasTeste as $venda) {
            DB::table('venda_itens')->where('venda_id', $venda->id)->delete();
            echo "   - Removidos itens da venda ID: " . $venda->id . "\n";
        }
        
        // Remover as vendas
        $vendasRemovidas = DB::table('vendas')
            ->where(function($query) {
                $query->where('valor_total', '<=', 10.00)
                      ->orWhere('observacoes', 'like', '%teste%')
                      ->orWhere('observacoes', 'like', '%test%')
                      ->orWhere('observacoes', 'like', '%TESTE%')
                      ->orWhere('observacoes', 'like', '%TEST%');
            })
            ->delete();
        
        echo "   - Removidas " . $vendasRemovidas . " vendas de teste\n";
    }
    
    // 2. Limpar ordens de serviço de teste
    echo "\n2. Limpando ordens de serviço de teste...\n";
    
    $ordensTeste = DB::table('ordens_servico')
        ->where(function($query) {
            $query->where('valor_total', '<=', 10.00)  // OS com valor baixo
                  ->orWhere('descricao', 'like', '%teste%')
                  ->orWhere('descricao', 'like', '%test%')
                  ->orWhere('descricao', 'like', '%TESTE%')
                  ->orWhere('descricao', 'like', '%TEST%')
                  ->orWhere('descricao', 'like', '%te%')  // Descrições muito curtas
                  ->orWhere('descricao', 'like', '%tes%');
        })
        ->get();
    
    echo "   - Encontradas " . $ordensTeste->count() . " ordens de serviço de teste\n";
    
    if ($ordensTeste->count() > 0) {
        $ordensRemovidas = DB::table('ordens_servico')
            ->where(function($query) {
                $query->where('valor_total', '<=', 10.00)
                      ->orWhere('descricao', 'like', '%teste%')
                      ->orWhere('descricao', 'like', '%test%')
                      ->orWhere('descricao', 'like', '%TESTE%')
                      ->orWhere('descricao', 'like', '%TEST%')
                      ->orWhere('descricao', 'like', '%te%')
                      ->orWhere('descricao', 'like', '%tes%');
            })
            ->delete();
        
        echo "   - Removidas " . $ordensRemovidas . " ordens de serviço de teste\n";
    }
    
    // 3. Limpar arquivos NFe de teste
    echo "\n3. Limpando arquivos NFe de teste...\n";
    
    $nfePath = storage_path('app/nfe/');
    if (is_dir($nfePath)) {
        $arquivos = glob($nfePath . 'nfe_*.xml');
        $arquivosRemovidos = 0;
        
        foreach ($arquivos as $arquivo) {
            // Extrair ID do nome do arquivo
            if (preg_match('/nfe_(\d+)\.xml$/', $arquivo, $matches)) {
                $id = $matches[1];
                
                // Verificar se é um ID de teste (números altos ou específicos)
                if ($id >= 9999 || in_array($id, [18, 19, 20, 21])) {
                    unlink($arquivo);
                    $arquivosRemovidos++;
                    echo "   - Removido arquivo: " . basename($arquivo) . "\n";
                }
            }
        }
        
        // Remover PDFs correspondentes
        $pdfs = glob($nfePath . 'nfe_*.pdf');
        foreach ($pdfs as $pdf) {
            if (preg_match('/nfe_(\d+)\.pdf$/', $pdf, $matches)) {
                $id = $matches[1];
                if ($id >= 9999 || in_array($id, [18, 19, 20, 21])) {
                    unlink($pdf);
                    echo "   - Removido PDF: " . basename($pdf) . "\n";
                }
            }
        }
        
        echo "   - Removidos " . $arquivosRemovidos . " arquivos XML de teste\n";
    }
    
    // 4. Limpar logs de teste (opcional)
    echo "\n4. Limpando logs de teste...\n";
    
    // Remover logs muito recentes (últimas 24h) que podem ser de teste
    $logsRemovidos = DB::table('logs')
        ->where('created_at', '>=', now()->subDay())
        ->where(function($query) {
            $query->where('message', 'like', '%teste%')
                  ->orWhere('message', 'like', '%TESTE%')
                  ->orWhere('message', 'like', '%test%')
                  ->orWhere('message', 'like', '%TEST%');
        })
        ->delete();
    
    echo "   - Removidos " . $logsRemovidos . " logs de teste\n";
    
    // 5. Resetar auto-increment se necessário
    echo "\n5. Verificando sequências...\n";
    
    // Verificar se há gaps grandes nos IDs
    $ultimaVenda = DB::table('vendas')->max('id');
    $ultimaOS = DB::table('ordens_servico')->max('id');
    
    echo "   - Último ID de venda: " . ($ultimaVenda ?? 0) . "\n";
    echo "   - Último ID de OS: " . ($ultimaOS ?? 0) . "\n";
    
    echo "\n=== LIMPEZA CONCLUÍDA ===\n";
    echo "Dados de teste removidos com sucesso!\n";
    
    // Log da operação
    Log::info('Limpeza de dados de teste executada', [
        'vendas_removidas' => $vendasRemovidas ?? 0,
        'ordens_removidas' => $ordensRemovidas ?? 0,
        'arquivos_removidos' => $arquivosRemovidos ?? 0,
        'logs_removidos' => $logsRemovidos ?? 0
    ]);
    
} catch (Exception $e) {
    echo "\nERRO: " . $e->getMessage() . "\n";
    Log::error('Erro na limpeza de dados de teste', [
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
}

echo "\nPressione Enter para sair...";
fgets(STDIN);
?> 