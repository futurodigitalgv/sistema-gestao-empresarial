<?php

// Script para limpar dados de teste dos últimos 60 dias
// Versão corrigida com colunas adequadas

// Configurações do banco de dados
$host = 'localhost';
$dbname = 'samu6922_gestao';
$username = 'samu6922_futurodigital';
$password = 'Davy1009+';

echo "=== LIMPEZA DE DADOS DE TESTE (ÚLTIMOS 60 DIAS) ===\n";
echo "Iniciando limpeza automática...\n\n";

try {
    // Conectar ao banco
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Conexão com banco estabelecida.\n\n";
    
    // 1. Limpar vendas de teste dos últimos 60 dias
    echo "1. Limpando vendas de teste (últimos 60 dias)...\n";
    
    // Primeiro vamos verificar se a coluna valor_total existe
    $stmt = $pdo->query("DESCRIBE vendas");
    $colunas = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $colunaValor = in_array('valor_total', $colunas) ? 'valor_total' : 'valor';
    
    $sql = "DELETE FROM vendas WHERE created_at >= DATE_SUB(NOW(), INTERVAL 60 DAY) 
            AND ($colunaValor <= 10.00 OR observacoes LIKE '%teste%' OR observacoes LIKE '%test%')";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $vendasRemovidas = $stmt->rowCount();
    
    echo "   - Removidas " . $vendasRemovidas . " vendas de teste\n";
    
    // 2. Limpar ordens de serviço de teste dos últimos 60 dias
    echo "\n2. Limpando ordens de serviço de teste (últimos 60 dias)...\n";
    
    $sql = "DELETE FROM ordem_servicos WHERE created_at >= DATE_SUB(NOW(), INTERVAL 60 DAY) 
            AND (orcamento <= 10.00 OR descricao_servico LIKE '%teste%' OR descricao_servico LIKE '%test%' 
            OR descricao_servico LIKE '%te%' OR descricao_servico LIKE '%tes%')";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $ordensRemovidas = $stmt->rowCount();
    
    echo "   - Removidas " . $ordensRemovidas . " ordens de serviço de teste\n";
    
    // 3. Verificar e limpar logs de teste (se a tabela existir)
    echo "\n3. Verificando tabela de logs...\n";
    
    $logsRemovidos = 0;
    try {
        // Verificar se a tabela logs existe
        $stmt = $pdo->query("SHOW TABLES LIKE 'logs'");
        if ($stmt->rowCount() > 0) {
            echo "   - Tabela logs encontrada, limpando logs de teste...\n";
            
            $sql = "DELETE FROM logs WHERE created_at >= DATE_SUB(NOW(), INTERVAL 60 DAY) 
                    AND (message LIKE '%teste%' OR message LIKE '%test%' OR message LIKE '%9999%')";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $logsRemovidos = $stmt->rowCount();
            
            echo "   - Removidos " . $logsRemovidos . " logs de teste\n";
        } else {
            echo "   - Tabela logs não existe, pulando...\n";
        }
    } catch (Exception $e) {
        echo "   - Erro ao verificar logs: " . $e->getMessage() . "\n";
    }
    
    // 4. Limpar arquivos NFe de teste
    echo "\n4. Limpando arquivos NFe de teste...\n";
    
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
    } else {
        echo "   - Diretório de NFe não encontrado\n";
    }
    
    echo "\n=== LIMPEZA CONCLUÍDA ===\n";
    echo "Dados de teste dos últimos 60 dias removidos com sucesso!\n";
    echo "Vendas removidas: " . $vendasRemovidas . "\n";
    echo "Ordens removidas: " . $ordensRemovidas . "\n";
    echo "Logs removidos: " . $logsRemovidos . "\n";
    echo "Arquivos removidos: " . ($arquivosRemovidos ?? 0) . "\n";
    
} catch (PDOException $e) {
    echo "\nERRO DE CONEXÃO: " . $e->getMessage() . "\n";
    echo "Verifique as configurações do banco de dados no início do script.\n";
} catch (Exception $e) {
    echo "\nERRO: " . $e->getMessage() . "\n";
}

echo "\nPressione Enter para sair...";
fgets(STDIN);
?> 