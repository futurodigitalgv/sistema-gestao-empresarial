<?php

require_once 'vendor/autoload.php';

// Inicializar Laravel
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== TESTE DE ROTAS LOCAIS DE NFE ===\n";

// Testar se as rotas existem
$routes = app('router')->getRoutes();
$localPdfRoute = null;
$localXmlRoute = null;

foreach ($routes as $route) {
    if ($route->getName() === 'nfe.local.pdf') {
        $localPdfRoute = $route;
    }
    if ($route->getName() === 'nfe.local.xml') {
        $localXmlRoute = $route;
    }
}

echo "🔍 Verificando rotas:\n";
echo "   Rota nfe.local.pdf: " . ($localPdfRoute ? '✅ Encontrada' : '❌ Não encontrada') . "\n";
echo "   Rota nfe.local.xml: " . ($localXmlRoute ? '✅ Encontrada' : '❌ Não encontrada') . "\n";

if ($localPdfRoute) {
    echo "   URI da rota PDF: {$localPdfRoute->uri()}\n";
    echo "   Método: " . implode('|', $localPdfRoute->methods()) . "\n";
}
if ($localXmlRoute) {
    echo "   URI da rota XML: {$localXmlRoute->uri()}\n";
    echo "   Método: " . implode('|', $localXmlRoute->methods()) . "\n";
}

// Testar se os métodos do controlador existem
echo "\n🔍 Verificando métodos do controlador:\n";

$nfeController = new \App\Http\Controllers\NFeController();
$pdfMethodExists = method_exists($nfeController, 'baixarNfePdfLocal');
$xmlMethodExists = method_exists($nfeController, 'baixarNfeXmlLocal');

echo "   Método baixarNfePdfLocal: " . ($pdfMethodExists ? '✅ Existe' : '❌ Não existe') . "\n";
echo "   Método baixarNfeXmlLocal: " . ($xmlMethodExists ? '✅ Existe' : '❌ Não existe') . "\n";

// Testar geração de URLs
echo "\n🔗 Testando geração de URLs:\n";

try {
    $pdfUrl = route('nfe.local.pdf', 16);
    $xmlUrl = route('nfe.local.xml', 16);
    
    echo "   PDF URL: {$pdfUrl}\n";
    echo "   XML URL: {$xmlUrl}\n";
    
    echo "✅ URLs geradas com sucesso!\n";
} catch (Exception $e) {
    echo "❌ Erro ao gerar URLs: " . $e->getMessage() . "\n";
}

echo "\n=== FIM DO TESTE ===\n"; 