<?php

// Script para limpar TUDO do sistema
// ATENÇÃO: Este script remove TODAS as vendas e ordens de serviço!

// Configurações do banco
$host = 'localhost';
$dbname = 'samu6922_gestao';
$username = 'samu6922_futurodigital';
$password = 'Davy1009+';

echo "=== LIMPEZA COMPLETA DO SISTEMA ===\n";
echo "ATENÇÃO: Este script irá remover TODAS as vendas e ordens de serviço!\n";
echo "Esta operação NÃO pode ser desfeita!\n\n";

echo "Deseja continuar? (digite 'LIMPAR TUDO' para confirmar): ";
$handle = fopen("php://stdin", "r");
$confirmacao = trim(fgets($handle));
fclose($handle);

if ($confirmacao !== 'LIMPAR TUDO') {
    echo "Operação cancelada.\n";
    exit;
}

echo "\nIniciando limpeza completa...\n\n";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "Conexão estabelecida!\n\n";
    
    // 1. Contar registros antes da limpeza
    echo "1. Contando registros existentes...\n";
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM vendas");
    $totalVendas = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM venda_items");
    $totalItensVenda = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM ordem_servicos");
    $totalOrdens = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM parcelas");
    $totalParcelas = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    echo "   - Vendas: $totalVendas\n";
    echo "   - Itens de venda: $totalItensVenda\n";
    echo "   - Ordens de serviço: $totalOrdens\n";
    echo "   - Parcelas: $totalParcelas\n\n";
    
    // 2. Limpar parcelas primeiro (dependem de vendas)
    echo "2. Limpando parcelas...\n";
    $stmt = $pdo->query("DELETE FROM parcelas");
    $parcelasRemovidas = $stmt->rowCount();
    echo "   - Parcelas removidas: $parcelasRemovidas\n";
    
    // 3. Limpar itens de venda
    echo "\n3. Limpando itens de venda...\n";
    $stmt = $pdo->query("DELETE FROM venda_items");
    $itensRemovidos = $stmt->rowCount();
    echo "   - Itens de venda removidos: $itensRemovidos\n";
    
    // 4. Limpar vendas
    echo "\n4. Limpando vendas...\n";
    $stmt = $pdo->query("DELETE FROM vendas");
    $vendasRemovidas = $stmt->rowCount();
    echo "   - Vendas removidas: $vendasRemovidas\n";
    
    // 5. Limpar ordens de serviço
    echo "\n5. Limpando ordens de serviço...\n";
    $stmt = $pdo->query("DELETE FROM ordem_servicos");
    $ordensRemovidas = $stmt->rowCount();
    echo "   - Ordens de serviço removidas: $ordensRemovidas\n";
    
    // 6. Limpar arquivos NFe
    echo "\n6. Limpando arquivos NFe...\n";
    
    $arquivosRemovidos = 0;
    $diretorios = [
        'storage/app/nfe/',
        'storage/api/',
        'storage/nfe/',
        'app/storage/nfe/'
    ];
    
    foreach ($diretorios as $dir) {
        if (is_dir($dir)) {
            echo "   - Verificando diretório: $dir\n";
            
            // Remover todos os arquivos XML
            $xmls = glob($dir . 'nfe_*.xml');
            foreach ($xmls as $xml) {
                unlink($xml);
                $arquivosRemovidos++;
                echo "     - Removido: " . basename($xml) . "\n";
            }
            
            // Remover todos os arquivos PDF
            $pdfs = glob($dir . 'nfe_*.pdf');
            foreach ($pdfs as $pdf) {
                unlink($pdf);
                echo "     - Removido: " . basename($pdf) . "\n";
            }
        }
    }
    
    echo "   - Total de arquivos removidos: $arquivosRemovidos\n";
    
    // 7. Resetar auto-increment
    echo "\n7. Resetando contadores...\n";
    
    $pdo->query("ALTER TABLE vendas AUTO_INCREMENT = 1");
    $pdo->query("ALTER TABLE venda_items AUTO_INCREMENT = 1");
    $pdo->query("ALTER TABLE ordem_servicos AUTO_INCREMENT = 1");
    $pdo->query("ALTER TABLE parcelas AUTO_INCREMENT = 1");
    
    echo "   - Contadores resetados\n";
    
    // 8. Verificar se ficou limpo
    echo "\n8. Verificando limpeza...\n";
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM vendas");
    $vendasRestantes = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM ordem_servicos");
    $ordensRestantes = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    
    echo "   - Vendas restantes: $vendasRestantes\n";
    echo "   - Ordens restantes: $ordensRestantes\n";
    
    echo "\n=== LIMPEZA COMPLETA CONCLUÍDA ===\n";
    echo "✅ Sistema completamente limpo!\n";
    echo "✅ Relatórios não mostrarão mais dados antigos\n";
    echo "✅ Pronto para começar do zero!\n";
    
} catch (Exception $e) {
    echo "\nERRO: " . $e->getMessage() . "\n";
    echo "Arquivo: " . $e->getFile() . "\n";
    echo "Linha: " . $e->getLine() . "\n";
}

echo "\nPressione Enter para sair...";
fgets(STDIN);
?> 