<?php

// Script simples para limpar dados de teste
// Sem interação - executa automaticamente

require_once 'vendor/autoload.php';

// Carregar o Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

echo "=== LIMPEZA DE DADOS DE TESTE ===\n";
echo "Iniciando limpeza automática...\n\n";

try {
    // 1. Limpar vendas de teste recentes
    echo "1. Limpando vendas de teste...\n";
    
    $vendasRemovidas = DB::table('vendas')
        ->where('created_at', '>=', now()->subHours(24))
        ->where(function($query) {
            $query->where('valor_total', '<=', 10.00)
                  ->orWhere('observacoes', 'like', '%teste%')
                  ->orWhere('observacoes', 'like', '%test%');
        })
        ->delete();
    
    echo "   - Removidas " . $vendasRemovidas . " vendas de teste\n";
    
    // 2. Limpar ordens de serviço de teste
    echo "\n2. Limpando ordens de serviço de teste...\n";
    
    $ordensRemovidas = DB::table('ordens_servico')
        ->where('created_at', '>=', now()->subHours(24))
        ->where(function($query) {
            $query->where('valor_total', '<=', 10.00)
                  ->orWhere('descricao', 'like', '%teste%')
                  ->orWhere('descricao', 'like', '%test%')
                  ->orWhere('descricao', 'like', '%te%')
                  ->orWhere('descricao', 'like', '%tes%');
        })
        ->delete();
    
    echo "   - Removidas " . $ordensRemovidas . " ordens de serviço de teste\n";
    
    // 3. Limpar arquivos NFe de teste
    echo "\n3. Limpando arquivos NFe de teste...\n";
    
    $nfePath = storage_path('app/nfe/');
    if (is_dir($nfePath)) {
        $arquivosRemovidos = 0;
        
        // IDs específicos de teste
        $idsTeste = [18, 19, 20, 21, 9999];
        
        foreach ($idsTeste as $id) {
            $xmlFile = $nfePath . 'nfe_' . $id . '.xml';
            $pdfFile = $nfePath . 'nfe_' . $id . '.pdf';
            
            if (file_exists($xmlFile)) {
                unlink($xmlFile);
                $arquivosRemovidos++;
                echo "   - Removido: nfe_" . $id . ".xml\n";
            }
            
            if (file_exists($pdfFile)) {
                unlink($pdfFile);
                echo "   - Removido: nfe_" . $id . ".pdf\n";
            }
        }
        
        echo "   - Total de arquivos removidos: " . $arquivosRemovidos . "\n";
    }
    
    echo "\n=== LIMPEZA CONCLUÍDA ===\n";
    echo "Dados de teste removidos com sucesso!\n";
    
    // Log da operação
    Log::info('Limpeza automática de dados de teste executada', [
        'vendas_removidas' => $vendasRemovidas,
        'ordens_removidas' => $ordensRemovidas,
        'arquivos_removidos' => $arquivosRemovidos ?? 0
    ]);
    
} catch (Exception $e) {
    echo "\nERRO: " . $e->getMessage() . "\n";
    echo "Arquivo: " . $e->getFile() . "\n";
    echo "Linha: " . $e->getLine() . "\n";
    
    Log::error('Erro na limpeza automática', [
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
}

echo "\nPressione Enter para sair...";
fgets(STDIN);
?> 