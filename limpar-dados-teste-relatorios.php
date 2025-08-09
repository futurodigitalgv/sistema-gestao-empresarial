<?php

// Script para limpar dados de teste dos relatórios
// Remove apenas vendas e OS com valores baixos ou descrições de teste

// Configurações do banco
$host = 'localhost';
$dbname = 'samu6922_gestao';
$username = 'samu6922_futurodigital';
$password = 'Davy1009+';

echo "=== LIMPEZA DE DADOS DE TESTE DOS RELATÓRIOS ===\n";
echo "Este script remove apenas dados de teste (valores baixos e descrições de teste)\n\n";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Conexão estabelecida!\n\n";
    
    // 1. Limpar vendas de teste (valores baixos ou descrições de teste)
    echo "1. Limpando vendas de teste...\n";
    
    // Primeiro, vamos ver quais vendas serão removidas
    $sql = "SELECT id, valor_total, observacoes, created_at FROM vendas 
            WHERE valor_total <= 50.00 
            OR observacoes LIKE '%teste%' 
            OR observacoes LIKE '%test%'
            OR observacoes LIKE '%TESTE%'
            OR observacoes LIKE '%TEST%'
            ORDER BY created_at DESC";
    
    $stmt = $pdo->query($sql);
    $vendasParaRemover = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "   - Vendas encontradas para remoção: " . count($vendasParaRemover) . "\n";
    
    if (count($vendasParaRemover) > 0) {
        foreach ($vendasParaRemover as $venda) {
            echo "     ID: {$venda['id']}, Valor: R$ {$venda['valor_total']}, Data: {$venda['created_at']}\n";
        }
        
        // Remover itens das vendas primeiro
        $idsVendas = array_column($vendasParaRemover, 'id');
        $placeholders = str_repeat('?,', count($idsVendas) - 1) . '?';
        
        $sql = "DELETE FROM venda_items WHERE venda_id IN ($placeholders)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($idsVendas);
        $itensRemovidos = $stmt->rowCount();
        
        echo "   - Itens de venda removidos: $itensRemovidos\n";
        
        // Agora remover as vendas
        $sql = "DELETE FROM vendas WHERE id IN ($placeholders)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($idsVendas);
        $vendasRemovidas = $stmt->rowCount();
        
        echo "   - Vendas removidas: $vendasRemovidas\n";
    }
    
    // 2. Limpar ordens de serviço de teste
    echo "\n2. Limpando ordens de serviço de teste...\n";
    
    $sql = "SELECT id, orcamento, descricao_servico, created_at FROM ordem_servicos 
            WHERE orcamento <= 50.00 
            OR descricao_servico LIKE '%teste%' 
            OR descricao_servico LIKE '%test%'
            OR descricao_servico LIKE '%TESTE%'
            OR descricao_servico LIKE '%TEST%'
            ORDER BY created_at DESC";
    
    $stmt = $pdo->query($sql);
    $ordensParaRemover = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "   - Ordens de serviço encontradas para remoção: " . count($ordensParaRemover) . "\n";
    
    if (count($ordensParaRemover) > 0) {
        foreach ($ordensParaRemover as $ordem) {
            echo "     ID: {$ordem['id']}, Valor: R$ {$ordem['orcamento']}, Data: {$ordem['created_at']}\n";
        }
        
        $idsOrdens = array_column($ordensParaRemover, 'id');
        $placeholders = str_repeat('?,', count($idsOrdens) - 1) . '?';
        
        $sql = "DELETE FROM ordem_servicos WHERE id IN ($placeholders)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($idsOrdens);
        $ordensRemovidas = $stmt->rowCount();
        
        echo "   - Ordens de serviço removidas: $ordensRemovidas\n";
    }
    
    // 3. Limpar arquivos NFe de teste
    echo "\n3. Limpando arquivos NFe de teste...\n";
    
    $arquivosRemovidos = 0;
    
    // IDs das vendas e ordens removidas
    $todosIds = array_merge($idsVendas ?? [], $idsOrdens ?? []);
    
    if (!empty($todosIds)) {
        $diretorios = [
            'storage/app/nfe/',
            'storage/api/',
            'storage/nfe/',
            'app/storage/nfe/'
        ];
        
        foreach ($diretorios as $dir) {
            if (is_dir($dir)) {
                echo "   - Verificando diretório: $dir\n";
                
                foreach ($todosIds as $id) {
                    $xmlFile = $dir . 'nfe_' . $id . '.xml';
                    $pdfFile = $dir . 'nfe_' . $id . '.pdf';
                    
                    if (file_exists($xmlFile)) {
                        unlink($xmlFile);
                        $arquivosRemovidos++;
                        echo "     - Removido: nfe_" . $id . ".xml\n";
                    }
                    
                    if (file_exists($pdfFile)) {
                        unlink($pdfFile);
                        echo "     - Removido: nfe_" . $id . ".pdf\n";
                    }
                }
            }
        }
    }
    
    echo "\n=== LIMPEZA CONCLUÍDA ===\n";
    echo "Dados de teste removidos dos relatórios:\n";
    echo "- Vendas removidas: " . ($vendasRemovidas ?? 0) . "\n";
    echo "- Ordens de serviço removidas: " . ($ordensRemovidas ?? 0) . "\n";
    echo "- Arquivos NFe removidos: " . $arquivosRemovidos . "\n";
    
    echo "\nAgora os relatórios não mostrarão mais dados de teste!\n";
    
} catch (Exception $e) {
    echo "ERRO: " . $e->getMessage() . "\n";
}

echo "\nPressione Enter para sair...";
fgets(STDIN);
?> 