<?php

require_once 'vendor/autoload.php';

// Inicializar Laravel
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\OrdemServicoController;
use App\Http\Controllers\NFeController;
use App\Models\OrdemServico;

echo "=== TESTE DE GERAÇÃO DE URLS PARA NFE TEMPORÁRIA ===\n";

// Simular o processo de conclusão de uma ordem
$ordemId = 16; // Ordem que sabemos que tem NFe temporária

try {
    $ordemServico = OrdemServico::find($ordemId);
    
    if (!$ordemServico) {
        echo "❌ Ordem de serviço ID {$ordemId} não encontrada\n";
        exit(1);
    }
    
    echo "📋 Ordem encontrada: ID {$ordemId}\n";
    echo "   Cliente: {$ordemServico->cliente->nome}\n";
    echo "   Status: {$ordemServico->status}\n";
    echo "   NFe emitida: " . ($ordemServico->nfe_emitida ? 'Sim' : 'Não') . "\n";
    
    // Simular o resultado da emissão de NFe temporária
    $resultado = [
        'success' => true,
        'message' => 'NFe de serviço gerada localmente (VPS offline)',
        'data' => [
            'chave' => '3125071234567890123455000000001601',
            'protocolo' => 'NFe gerada localmente - VPS offline',
            'temporaria' => true
        ]
    ];
    
    echo "\n📝 Resultado simulado da emissão:\n";
    echo "   Success: " . ($resultado['success'] ? 'Sim' : 'Não') . "\n";
    echo "   Temporária: " . (isset($resultado['data']['temporaria']) && $resultado['data']['temporaria'] ? 'Sim' : 'Não') . "\n";
    
    // Aplicar a mesma lógica do controlador
    $isTemporaria = isset($resultado['temporaria']) ? $resultado['temporaria'] : (isset($resultado['data']['temporaria']) ? $resultado['data']['temporaria'] : false);
    
    echo "\n🔍 Verificação de temporária:\n";
    echo "   isset(\$resultado['temporaria']): " . (isset($resultado['temporaria']) ? 'Sim' : 'Não') . "\n";
    echo "   \$resultado['temporaria']: " . (isset($resultado['temporaria']) ? ($resultado['temporaria'] ? 'true' : 'false') : 'N/A') . "\n";
    echo "   isset(\$resultado['data']['temporaria']): " . (isset($resultado['data']['temporaria']) ? 'Sim' : 'Não') . "\n";
    echo "   \$resultado['data']['temporaria']: " . (isset($resultado['data']['temporaria']) ? ($resultado['data']['temporaria'] ? 'true' : 'false') : 'N/A') . "\n";
    echo "   \$isTemporaria final: " . ($isTemporaria ? 'true' : 'false') . "\n";
    
    // Gerar URLs
    $pdfUrl = $isTemporaria ? route('nfe.local.pdf', $ordemId) : route('nfe.pdf', $ordemId);
    $xmlUrl = $isTemporaria ? route('nfe.local.xml', $ordemId) : route('nfe.xml', $ordemId);
    
    echo "\n🔗 URLs geradas:\n";
    echo "   PDF URL: {$pdfUrl}\n";
    echo "   XML URL: {$xmlUrl}\n";
    
    // Verificar se as rotas existem
    echo "\n🔍 Verificando se as rotas existem:\n";
    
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
    
    echo "   Rota nfe.local.pdf: " . ($localPdfRoute ? '✅ Encontrada' : '❌ Não encontrada') . "\n";
    echo "   Rota nfe.local.xml: " . ($localXmlRoute ? '✅ Encontrada' : '❌ Não encontrada') . "\n";
    
    if ($localPdfRoute) {
        echo "   URI da rota PDF: {$localPdfRoute->uri()}\n";
    }
    if ($localXmlRoute) {
        echo "   URI da rota XML: {$localXmlRoute->uri()}\n";
    }
    
    // Testar se os métodos do controlador existem
    echo "\n🔍 Verificando métodos do controlador:\n";
    
    $nfeController = new NFeController();
    $pdfMethodExists = method_exists($nfeController, 'baixarNfePdfLocal');
    $xmlMethodExists = method_exists($nfeController, 'baixarNfeXmlLocal');
    
    echo "   Método baixarNfePdfLocal: " . ($pdfMethodExists ? '✅ Existe' : '❌ Não existe') . "\n";
    echo "   Método baixarNfeXmlLocal: " . ($xmlMethodExists ? '✅ Existe' : '❌ Não existe') . "\n";
    
    echo "\n=== FIM DO TESTE ===\n";
    
} catch (Exception $e) {
    echo "❌ Erro: " . $e->getMessage() . "\n";
    echo "Arquivo: " . $e->getFile() . "\n";
    echo "Linha: " . $e->getLine() . "\n";
} 