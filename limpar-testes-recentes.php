<?php

// Script para limpar dados de teste recentes
// Versão mais segura - remove apenas dados muito recentes

require_once 'vendor/autoload.php';

// Carregar o Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

echo "=== LIMPEZA DE DADOS DE TESTE RECENTES ===\n";
echo "Este script irá remover apenas dados de teste muito recentes.\n";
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
    // 1. Limpar vendas de teste muito recentes (últimas 2 horas)
    echo "1. Limpando vendas de teste recentes...\n";
    
    $vendasRemovidas = DB::table('vendas')
        ->where('created_at', '>=', now()->subHours(2))
        ->where(function($query) {
            $query->where('valor_total', '<=', 5.00)  // Valores muito baixos
                  ->orWhere('observacoes', 'like', '%teste%')
                  ->orWhere('observacoes', 'like', '%test%')
                  ->orWhere('observacoes', 'like', '%TESTE%')
                  ->orWhere('observacoes', 'like', '%TEST%');
        })
        ->delete();
    
    echo "   - Removidas " . $vendasRemovidas . " vendas de teste recentes\n";
    
    // 2. Limpar ordens de serviço de teste muito recentes
    echo "\n2. Limpando ordens de serviço de teste recentes...\n";
    
    $ordensRemovidas = DB::table('ordens_servico')
        ->where('created_at', '>=', now()->subHours(2))
        ->where(function($query) {
            $query->where('valor_total', '<=', 5.00)
                  ->orWhere('descricao', 'like', '%teste%')
                  ->orWhere('descricao', 'like', '%test%')
                  ->orWhere('descricao', 'like', '%TESTE%')
                  ->orWhere('descricao', 'like', '%TEST%')
                  ->orWhere('descricao', 'like', '%te%')
                  ->orWhere('descricao', 'like', '%tes%');
        })
        ->delete();
    
    echo "   - Removidas " . $ordensRemovidas . " ordens de serviço de teste recentes\n";
    
    // 3. Limpar arquivos NFe específicos de teste
    echo "\n3. Limpando arquivos NFe de teste específicos...\n";
    
    $nfePath = storage_path('app/nfe/');
    if (is_dir($nfePath)) {
        $arquivosRemovidos = 0;
        
        // IDs específicos de teste que vimos nos logs
        $idsTeste = [18, 19, 20, 21, 9999];
        
        foreach ($idsTeste as $id) {
            $xmlFile = $nfePath . 'nfe_' . $id . '.xml';
            $pdfFile = $nfePath . 'nfe_' . $id . '.pdf';
            
            if (file_exists($xmlFile)) {
                unlink($xmlFile);
                $arquivosRemovidos++;
                echo "   - Removido XML: nfe_" . $id . ".xml\n";
            }
            
            if (file_exists($pdfFile)) {
                unlink($pdfFile);
                echo "   - Removido PDF: nfe_" . $id . ".pdf\n";
            }
        }
        
        echo "   - Removidos " . $arquivosRemovidos . " arquivos de teste\n";
    }
    
    // 4. Limpar logs de teste recentes
    echo "\n4. Limpando logs de teste recentes...\n";
    
    $logsRemovidos = DB::table('logs')
        ->where('created_at', '>=', now()->subHours(2))
        ->where(function($query) {
            $query->where('message', 'like', '%teste%')
                  ->orWhere('message', 'like', '%TESTE%')
                  ->orWhere('message', 'like', '%test%')
                  ->orWhere('message', 'like', '%TEST%')
                  ->orWhere('message', 'like', '%9999%'); // IDs de teste
        })
        ->delete();
    
    echo "   - Removidos " . $logsRemovidos . " logs de teste recentes\n";
    
    echo "\n=== LIMPEZA CONCLUÍDA ===\n";
    echo "Dados de teste recentes removidos com sucesso!\n";
    
    // Log da operação
    Log::info('Limpeza de dados de teste recentes executada', [
        'vendas_removidas' => $vendasRemovidas,
        'ordens_removidas' => $ordensRemovidas,
        'arquivos_removidos' => $arquivosRemovidos,
        'logs_removidos' => $logsRemovidos
    ]);
    
} catch (Exception $e) {
    echo "\nERRO: " . $e->getMessage() . "\n";
    Log::error('Erro na limpeza de dados de teste recentes', [
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ]);
}

echo "\nPressione Enter para sair...";
fgets(STDIN);
?> 