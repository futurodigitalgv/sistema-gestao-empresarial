<?php

// Script para limpar arquivos NFe de teste
echo "=== LIMPEZA DE ARQUIVOS NFE DE TESTE ===\n\n";

// Configurações do banco
$host = 'localhost';
$dbname = 'samu6922_gestao';
$username = 'samu6922_futurodigital';
$password = 'Davy1009+';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Conexão estabelecida!\n\n";
    
    // 1. Verificar IDs de teste no banco
    echo "1. Verificando IDs de teste no banco...\n";
    
    $sql = "SELECT id FROM vendas WHERE valor_total <= 10.00 OR observacoes LIKE '%teste%' OR observacoes LIKE '%test%'";
    $stmt = $pdo->query($sql);
    $vendasTeste = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $sql = "SELECT id FROM ordem_servicos WHERE orcamento <= 10.00 OR descricao_servico LIKE '%teste%' OR descricao_servico LIKE '%test%'";
    $stmt = $pdo->query($sql);
    $ordensTeste = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $idsTeste = array_merge($vendasTeste, $ordensTeste);
    $idsTeste = array_unique($idsTeste);
    
    echo "   - IDs de teste encontrados: " . implode(', ', $idsTeste) . "\n";
    
    // 2. Limpar arquivos NFe de teste
    echo "\n2. Limpando arquivos NFe de teste...\n";
    
    $arquivosRemovidos = 0;
    
    // Diretórios possíveis
    $diretorios = [
        'storage/app/nfe/',
        'storage/api/',
        'storage/nfe/',
        'app/storage/nfe/'
    ];
    
    foreach ($diretorios as $dir) {
        if (is_dir($dir)) {
            echo "   - Verificando diretório: $dir\n";
            
            // IDs específicos de teste + IDs do banco
            $idsParaLimpar = array_merge([10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 9999], $idsTeste);
            $idsParaLimpar = array_unique($idsParaLimpar);
            
            foreach ($idsParaLimpar as $id) {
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
    
    echo "\n=== LIMPEZA CONCLUÍDA ===\n";
    echo "Arquivos NFe removidos: " . $arquivosRemovidos . "\n";
    
} catch (Exception $e) {
    echo "ERRO: " . $e->getMessage() . "\n";
}

echo "\nPressione Enter para sair...";
fgets(STDIN);
?> 