<?php

// Script para verificar dados de teste antes de remover
echo "=== VERIFICAÇÃO DE DADOS DE TESTE ===\n\n";

// Configurações do banco
$host = 'localhost';
$dbname = 'samu6922_gestao';
$username = 'samu6922_futurodigital';
$password = 'Davy1009+';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Conexão estabelecida!\n\n";
    
    // 1. Verificar vendas de teste
    echo "=== VENDAS DE TESTE ===\n";
    
    $sql = "SELECT id, valor_total, observacoes, created_at, cliente_id FROM vendas 
            WHERE valor_total <= 50.00 
            OR observacoes LIKE '%teste%' 
            OR observacoes LIKE '%test%'
            OR observacoes LIKE '%TESTE%'
            OR observacoes LIKE '%TEST%'
            ORDER BY created_at DESC";
    
    $stmt = $pdo->query($sql);
    $vendasTeste = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Total de vendas de teste encontradas: " . count($vendasTeste) . "\n\n";
    
    if (count($vendasTeste) > 0) {
        foreach ($vendasTeste as $venda) {
            echo "ID: {$venda['id']} | Valor: R$ {$venda['valor_total']} | Data: {$venda['created_at']}\n";
            echo "Obs: " . ($venda['observacoes'] ?: 'Nenhuma') . "\n";
            echo "---\n";
        }
    }
    
    // 2. Verificar ordens de serviço de teste
    echo "\n=== ORDENS DE SERVIÇO DE TESTE ===\n";
    
    $sql = "SELECT id, orcamento, descricao_servico, created_at, cliente_id FROM ordem_servicos 
            WHERE orcamento <= 50.00 
            OR descricao_servico LIKE '%teste%' 
            OR descricao_servico LIKE '%test%'
            OR descricao_servico LIKE '%TESTE%'
            OR descricao_servico LIKE '%TEST%'
            ORDER BY created_at DESC";
    
    $stmt = $pdo->query($sql);
    $ordensTeste = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Total de ordens de serviço de teste encontradas: " . count($ordensTeste) . "\n\n";
    
    if (count($ordensTeste) > 0) {
        foreach ($ordensTeste as $ordem) {
            echo "ID: {$ordem['id']} | Valor: R$ {$ordem['orcamento']} | Data: {$ordem['created_at']}\n";
            echo "Desc: " . ($ordem['descricao_servico'] ?: 'Nenhuma') . "\n";
            echo "---\n";
        }
    }
    
    // 3. Verificar arquivos NFe de teste
    echo "\n=== ARQUIVOS NFE DE TESTE ===\n";
    
    $diretorios = [
        'storage/app/nfe/',
        'storage/api/',
        'storage/nfe/',
        'app/storage/nfe/'
    ];
    
    $arquivosEncontrados = [];
    
    foreach ($diretorios as $dir) {
        if (is_dir($dir)) {
            echo "Verificando diretório: $dir\n";
            
            $arquivos = glob($dir . 'nfe_*.xml');
            foreach ($arquivos as $arquivo) {
                if (preg_match('/nfe_(\d+)\.xml$/', $arquivo, $matches)) {
                    $id = $matches[1];
                    $arquivosEncontrados[] = $id;
                    echo "  - nfe_{$id}.xml\n";
                }
            }
            
            $pdfs = glob($dir . 'nfe_*.pdf');
            foreach ($pdfs as $pdf) {
                if (preg_match('/nfe_(\d+)\.pdf$/', $pdf, $matches)) {
                    $id = $matches[1];
                    echo "  - nfe_{$id}.pdf\n";
                }
            }
        }
    }
    
    echo "\nTotal de arquivos NFe encontrados: " . count($arquivosEncontrados) . "\n";
    
    // 4. Resumo
    echo "\n=== RESUMO ===\n";
    echo "Vendas de teste: " . count($vendasTeste) . "\n";
    echo "Ordens de serviço de teste: " . count($ordensTeste) . "\n";
    echo "Arquivos NFe: " . count($arquivosEncontrados) . "\n";
    
    if (count($vendasTeste) > 0 || count($ordensTeste) > 0) {
        echo "\nPara remover estes dados, execute: php limpar-dados-teste-relatorios.php\n";
    } else {
        echo "\nNenhum dado de teste encontrado!\n";
    }
    
} catch (Exception $e) {
    echo "ERRO: " . $e->getMessage() . "\n";
}

echo "\nPressione Enter para sair...";
fgets(STDIN);
?> 