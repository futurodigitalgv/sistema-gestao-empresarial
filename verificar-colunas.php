<?php

// Script para verificar as colunas das tabelas
echo "=== VERIFICANDO COLUNAS DAS TABELAS ===\n\n";

// Configurações do banco
$host = 'localhost';
$dbname = 'samu6922_gestao';
$username = 'samu6922_futurodigital';
$password = 'Davy1009+';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Conexão estabelecida!\n\n";
    
    // Verificar colunas da tabela vendas
    echo "=== COLUNAS DA TABELA 'vendas' ===\n";
    $stmt = $pdo->query("DESCRIBE vendas");
    $colunas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($colunas as $coluna) {
        echo "- " . $coluna['Field'] . " (" . $coluna['Type'] . ")\n";
    }
    
    echo "\n=== COLUNAS DA TABELA 'ordem_servicos' ===\n";
    $stmt = $pdo->query("DESCRIBE ordem_servicos");
    $colunas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    foreach ($colunas as $coluna) {
        echo "- " . $coluna['Field'] . " (" . $coluna['Type'] . ")\n";
    }
    
    // Verificar algumas linhas de exemplo
    echo "\n=== EXEMPLOS DE DADOS ===\n";
    
    echo "Vendas (primeiras 3 linhas):\n";
    $stmt = $pdo->query("SELECT * FROM vendas LIMIT 3");
    $vendas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($vendas as $venda) {
        echo "- ID: " . $venda['id'] . ", Valor: " . ($venda['valor_total'] ?? $venda['valor'] ?? 'N/A') . ", Obs: " . ($venda['observacoes'] ?? 'N/A') . "\n";
    }
    
    echo "\nOrdens de Serviço (primeiras 3 linhas):\n";
    $stmt = $pdo->query("SELECT * FROM ordem_servicos LIMIT 3");
    $ordens = $stmt->fetchAll(PDO::FETCH_ASSOC);
    foreach ($ordens as $ordem) {
        echo "- ID: " . $ordem['id'] . ", Valor: " . ($ordem['valor_total'] ?? $ordem['valor'] ?? 'N/A') . ", Desc: " . ($ordem['descricao'] ?? 'N/A') . "\n";
    }
    
} catch (Exception $e) {
    echo "ERRO: " . $e->getMessage() . "\n";
}

echo "\nPressione Enter para sair...";
fgets(STDIN);
?> 