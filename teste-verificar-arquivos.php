<?php
// Script simples para verificar arquivos da NFe
echo "=== VERIFICAÇÃO DE ARQUIVOS NFE ===\n\n";

$ordemId = 12; // ID da ordem testada

echo "🔍 Verificando arquivos para ordem ID: {$ordemId}\n\n";

// Caminhos dos arquivos
$xmlPath = "/home2/samu6922/public_html/sistema/storage/app/nfe/nfe_{$ordemId}.xml";
$pdfPath = "/home2/samu6922/public_html/sistema/storage/app/nfe/nfe_{$ordemId}.pdf";

echo "📁 Verificando XML:\n";
if (file_exists($xmlPath)) {
    echo "✅ XML existe: " . basename($xmlPath) . "\n";
    echo "   Tamanho: " . filesize($xmlPath) . " bytes\n";
    echo "   Legível: " . (is_readable($xmlPath) ? 'Sim' : 'Não') . "\n";
    echo "   Permissões: " . substr(sprintf('%o', fileperms($xmlPath)), -4) . "\n";
} else {
    echo "❌ XML não existe: {$xmlPath}\n";
}

echo "\n📁 Verificando PDF:\n";
if (file_exists($pdfPath)) {
    echo "✅ PDF existe: " . basename($pdfPath) . "\n";
    echo "   Tamanho: " . filesize($pdfPath) . " bytes\n";
    echo "   Legível: " . (is_readable($pdfPath) ? 'Sim' : 'Não') . "\n";
    echo "   Permissões: " . substr(sprintf('%o', fileperms($pdfPath)), -4) . "\n";
} else {
    echo "❌ PDF não existe: {$pdfPath}\n";
}

echo "\n📋 Verificando diretório:\n";
$nfeDir = "/home2/samu6922/public_html/sistema/storage/app/nfe";
if (is_dir($nfeDir)) {
    echo "✅ Diretório existe: {$nfeDir}\n";
    echo "   Permissões: " . substr(sprintf('%o', fileperms($nfeDir)), -4) . "\n";
    echo "   Legível: " . (is_readable($nfeDir) ? 'Sim' : 'Não') . "\n";
    
    // Listar arquivos no diretório
    $files = scandir($nfeDir);
    echo "   Arquivos no diretório:\n";
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            $filePath = $nfeDir . '/' . $file;
            echo "     - {$file} (" . filesize($filePath) . " bytes)\n";
        }
    }
} else {
    echo "❌ Diretório não existe: {$nfeDir}\n";
}

echo "\n🔗 Testando URLs:\n";
$baseUrl = "https://minhagestaopro.com";
echo "PDF URL: {$baseUrl}/nfe/pdf/{$ordemId}\n";
echo "XML URL: {$baseUrl}/nfe/xml/{$ordemId}\n";

echo "\n=== FIM DA VERIFICAÇÃO ===\n"; 