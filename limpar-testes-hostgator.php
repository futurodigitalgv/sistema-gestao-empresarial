<?php

// Script para limpar dados de teste no Hostgator
// Versão independente do Laravel

// Configurações do banco de dados
$host = 'localhost';
$dbname = 'samu6922_gestao';
$username = 'samu6922_futurodigital';
$password = 'Davy1009+';

echo "=== LIMPEZA DE DADOS DE TESTE ===\n";
echo "Iniciando limpeza automática...\n\n";

try {
    // Conectar ao banco
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Conexão com banco estabelecida.\n\n";
    
    // 1. Limpar vendas de teste
    echo "1. Limpando vendas de teste...\n";
    
    $sql = "DELETE FROM vendas WHERE created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR) 
            AND (valor_total <= 10.00 OR observacoes LIKE '%teste%' OR observacoes LIKE '%test%')";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $vendasRemovidas = $stmt->rowCount();
    
    echo "   - Removidas " . $vendasRemovidas . " vendas de teste\n";
    
    // 2. Limpar ordens de serviço de teste
    echo "\n2. Limpando ordens de serviço de teste...\n";
    
    $sql = "DELETE FROM ordem_servicos WHERE created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR) 
            AND (valor_total <= 10.00 OR descricao LIKE '%teste%' OR descricao LIKE '%test%' 
            OR descricao LIKE '%te%' OR descricao LIKE '%tes%')";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $ordensRemovidas = $stmt->rowCount();
    
    echo "   - Removidas " . $ordensRemovidas . " ordens de serviço de teste\n";
    
    // 3. Limpar logs de teste
    echo "\n3. Limpando logs de teste...\n";
    
    $sql = "DELETE FROM logs WHERE created_at >= DATE_SUB(NOW(), INTERVAL 24 HOUR) 
            AND (message LIKE '%teste%' OR message LIKE '%test%' OR message LIKE '%9999%')";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $logsRemovidos = $stmt->rowCount();
    
    echo "   - Removidos " . $logsRemovidos . " logs de teste\n";
    
    echo "\n=== LIMPEZA CONCLUÍDA ===\n";
    echo "Dados de teste removidos com sucesso!\n";
    echo "Vendas removidas: " . $vendasRemovidas . "\n";
    echo "Ordens removidas: " . $ordensRemovidas . "\n";
    echo "Logs removidos: " . $logsRemovidos . "\n";
    
} catch (PDOException $e) {
    echo "\nERRO DE CONEXÃO: " . $e->getMessage() . "\n";
    echo "Verifique as configurações do banco de dados no início do script.\n";
} catch (Exception $e) {
    echo "\nERRO: " . $e->getMessage() . "\n";
}

echo "\nPressione Enter para sair...";
fgets(STDIN);
?> 