<?php

// Script para testar conexão com o banco
echo "=== TESTE DE CONEXÃO COM BANCO ===\n\n";

// Configurações possíveis
$configs = [
    [
        'host' => 'localhost',
        'dbname' => 'samu6922_gestao',
        'username' => 'samu6922_gestao',
        'password' => 'Davy1009+',
        'desc' => 'Usuário padrão do Hostgator'
    ],
    [
        'host' => 'localhost',
        'dbname' => 'samu6922_gestao',
        'username' => 'cpses_sa8w326h6p',
        'password' => 'Davy1009+',
        'desc' => 'Usuário sem @localhost'
    ],
    [
        'host' => 'localhost',
        'dbname' => 'samu6922_gestao',
        'username' => 'samu6922',
        'password' => 'Davy1009+',
        'desc' => 'Usuário do cPanel'
    ],
    [
        'host' => 'localhost',
        'dbname' => 'samu6922_gestao',
        'username' => 'cpses_sa8w326h6p@localhost',
        'password' => 'Davy1009+',
        'desc' => 'Usuário completo (original)'
    ]
];

foreach ($configs as $i => $config) {
    echo "Teste " . ($i + 1) . ": " . $config['desc'] . "\n";
    echo "Host: " . $config['host'] . "\n";
    echo "DB: " . $config['dbname'] . "\n";
    echo "User: " . $config['username'] . "\n";
    
    try {
        $pdo = new PDO(
            "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8", 
            $config['username'], 
            $config['password']
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Testar se consegue acessar as tabelas
        $stmt = $pdo->query("SHOW TABLES");
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        echo "✅ CONEXÃO OK!\n";
        echo "Tabelas encontradas: " . count($tables) . "\n";
        echo "Primeiras tabelas: " . implode(', ', array_slice($tables, 0, 5)) . "\n";
        
        // Verificar se as tabelas que precisamos existem
        $tabelasNecessarias = ['vendas', 'ordem_servicos'];
        foreach ($tabelasNecessarias as $tabela) {
            if (in_array($tabela, $tables)) {
                echo "✅ Tabela '$tabela' existe\n";
            } else {
                echo "❌ Tabela '$tabela' NÃO existe\n";
            }
        }
        
        echo "\n🎉 CONFIGURAÇÃO FUNCIONANDO!\n";
        echo "Use esta configuração no script de limpeza:\n";
        echo "Host: " . $config['host'] . "\n";
        echo "DB: " . $config['dbname'] . "\n";
        echo "User: " . $config['username'] . "\n";
        echo "Pass: " . $config['password'] . "\n";
        
        break;
        
    } catch (PDOException $e) {
        echo "❌ ERRO: " . $e->getMessage() . "\n";
    }
    
    echo "\n" . str_repeat("-", 50) . "\n\n";
}

echo "\nPressione Enter para sair...";
fgets(STDIN);
?> 