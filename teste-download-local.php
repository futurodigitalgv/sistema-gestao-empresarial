<?php
// Teste de download dos arquivos locais da NFe
echo "=== TESTE DE DOWNLOAD LOCAL DE NFE ===\n\n";

// Configurar autoload do Laravel
require_once 'vendor/autoload.php';

// Inicializar Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Http\Controllers\NFeController;

try {
    $ordemId = 15; // ID da ordem que foi testada
    
    echo "🔍 Verificando arquivos da NFe para ordem ID: {$ordemId}\n\n";
    
    // Verificar se os arquivos existem
    $xmlPath = storage_path('app/nfe/nfe_' . $ordemId . '.xml');
    $pdfPath = storage_path('app/nfe/nfe_' . $ordemId . '.pdf');
    
    echo "📁 Verificando arquivos:\n";
    if (file_exists($xmlPath)) {
        echo "✅ XML encontrado: " . basename($xmlPath) . " (" . filesize($xmlPath) . " bytes)\n";
        echo "   Caminho completo: {$xmlPath}\n";
    } else {
        echo "❌ XML não encontrado: {$xmlPath}\n";
    }
    
    if (file_exists($pdfPath)) {
        echo "✅ PDF encontrado: " . basename($pdfPath) . " (" . filesize($pdfPath) . " bytes)\n";
        echo "   Caminho completo: {$pdfPath}\n";
    } else {
        echo "❌ PDF não encontrado: {$pdfPath}\n";
    }
    
    echo "\n🔗 Testando URLs de download:\n";
    
    // Testar URLs antigas (que falharam)
    $pdfUrlOld = url("/nfe/pdf/{$ordemId}");
    $xmlUrlOld = url("/nfe/xml/{$ordemId}");
    echo "📄 URL antiga do PDF: {$pdfUrlOld}\n";
    echo "📄 URL antiga do XML: {$xmlUrlOld}\n";
    
    // Testar URLs novas (locais)
    $pdfUrlNew = url("/nfe/local/pdf/{$ordemId}");
    $xmlUrlNew = url("/nfe/local/xml/{$ordemId}");
    echo "📄 URL nova do PDF: {$pdfUrlNew}\n";
    echo "📄 URL nova do XML: {$xmlUrlNew}\n";
    
    echo "\n🧪 Testando controlador de download local:\n";
    
    try {
        $nfeController = new NFeController();
        
        // Testar download do PDF local
        echo "📄 Testando download do PDF local...\n";
        $pdfResponse = $nfeController->baixarNfePdfLocal($ordemId);
        
        if ($pdfResponse instanceof \Illuminate\Http\Response) {
            echo "✅ PDF local pode ser baixado via controlador\n";
            echo "   Content-Type: " . $pdfResponse->headers->get('Content-Type') . "\n";
            echo "   Content-Disposition: " . $pdfResponse->headers->get('Content-Disposition') . "\n";
        } else {
            echo "❌ Erro no download do PDF local: " . json_encode($pdfResponse->getData()) . "\n";
        }
        
        // Testar download do XML local
        echo "📄 Testando download do XML local...\n";
        $xmlResponse = $nfeController->baixarNfeXmlLocal($ordemId);
        
        if ($xmlResponse instanceof \Illuminate\Http\Response) {
            echo "✅ XML local pode ser baixado via controlador\n";
            echo "   Content-Type: " . $xmlResponse->headers->get('Content-Type') . "\n";
            echo "   Content-Disposition: " . $xmlResponse->headers->get('Content-Disposition') . "\n";
        } else {
            echo "❌ Erro no download do XML local: " . json_encode($xmlResponse->getData()) . "\n";
        }
        
    } catch (\Exception $e) {
        echo "❌ Erro ao testar controlador local: " . $e->getMessage() . "\n";
    }
    
    echo "\n📋 Verificando permissões de diretório:\n";
    $nfeDir = storage_path('app/nfe');
    if (is_dir($nfeDir)) {
        echo "✅ Diretório NFe existe: {$nfeDir}\n";
        echo "   Permissões: " . substr(sprintf('%o', fileperms($nfeDir)), -4) . "\n";
        echo "   Legível: " . (is_readable($nfeDir) ? 'Sim' : 'Não') . "\n";
    } else {
        echo "❌ Diretório NFe não existe: {$nfeDir}\n";
    }
    
    if (file_exists($xmlPath)) {
        echo "   XML legível: " . (is_readable($xmlPath) ? 'Sim' : 'Não') . "\n";
        echo "   XML permissões: " . substr(sprintf('%o', fileperms($xmlPath)), -4) . "\n";
    }
    
    if (file_exists($pdfPath)) {
        echo "   PDF legível: " . (is_readable($pdfPath) ? 'Sim' : 'Não') . "\n";
        echo "   PDF permissões: " . substr(sprintf('%o', fileperms($pdfPath)), -4) . "\n";
    }
    
} catch (\Exception $e) {
    echo "❌ Erro durante o teste: " . $e->getMessage() . "\n";
    echo "Arquivo: " . $e->getFile() . "\n";
    echo "Linha: " . $e->getLine() . "\n";
}

echo "\n=== FIM DO TESTE ===\n"; 