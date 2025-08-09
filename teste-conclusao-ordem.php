<?php
// Teste de conclusão de ordem de serviço com download automático de NFe
echo "=== TESTE DE CONCLUSÃO DE ORDEM DE SERVIÇO ===\n\n";

// Configurar autoload do Laravel
require_once 'vendor/autoload.php';

// Inicializar Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\OrdemServico;
use App\Http\Controllers\OrdemServicoController;
use App\Http\Controllers\NFeController;

try {
    // Buscar uma ordem de serviço aprovada que não foi concluída
    $ordemServico = OrdemServico::where('aprovado_reprovado', 'aprovado')
        ->where('status', '!=', 'concluido')
        ->where('gerar_nfe', true)
        ->where('nfe_emitida', false)
        ->first();

    if (!$ordemServico) {
        echo "❌ Nenhuma ordem de serviço encontrada para teste.\n";
        echo "Crie uma ordem de serviço com:\n";
        echo "- Status: aprovado\n";
        echo "- Gerar NFe: sim\n";
        echo "- NFe emitida: não\n\n";
        exit;
    }

    echo "📋 Dados da Ordem de Serviço:\n";
    echo "- ID: {$ordemServico->id}\n";
    echo "- Cliente: {$ordemServico->cliente->nome}\n";
    echo "- Serviço: {$ordemServico->descricao_servico}\n";
    echo "- Valor: R$ " . number_format($ordemServico->orcamento, 2, ',', '.') . "\n";
    echo "- Status: {$ordemServico->status}\n";
    echo "- Aprovação: {$ordemServico->aprovado_reprovado}\n";
    echo "- Gerar NFe: " . ($ordemServico->gerar_nfe ? 'Sim' : 'Não') . "\n";
    echo "- NFe Emitida: " . ($ordemServico->nfe_emitida ? 'Sim' : 'Não') . "\n\n";

    // Simular autenticação do usuário
    $user = $ordemServico->credencial->user;
    auth()->login($user);

    echo "🔐 Usuário autenticado: {$user->name}\n";
    echo "🏢 Credencial: {$ordemServico->credencial->razao_social}\n\n";

    // Testar emissão de NFe diretamente
    echo "🚀 Testando emissão de NFe...\n";
    $nfeController = new NFeController();
    $resultado = $nfeController->emitirNFeServico($ordemServico);

    if ($resultado['success']) {
        echo "✅ NFe emitida com sucesso!\n";
        echo "- Chave: " . ($resultado['data']['chave'] ?? 'N/A') . "\n";
        echo "- Protocolo: " . ($resultado['data']['protocolo'] ?? 'N/A') . "\n";
        echo "- Temporária: " . (isset($resultado['data']['temporaria']) && $resultado['data']['temporaria'] ? 'Sim' : 'Não') . "\n\n";

        // Verificar se os arquivos foram criados
        $xmlPath = storage_path('app/nfe/nfe_' . $ordemServico->id . '.xml');
        $pdfPath = storage_path('app/nfe/nfe_' . $ordemServico->id . '.pdf');

        echo "📁 Verificando arquivos gerados:\n";
        if (file_exists($xmlPath)) {
            echo "✅ XML criado: " . basename($xmlPath) . " (" . filesize($xmlPath) . " bytes)\n";
        } else {
            echo "❌ XML não encontrado\n";
        }

        if (file_exists($pdfPath)) {
            echo "✅ PDF criado: " . basename($pdfPath) . " (" . filesize($pdfPath) . " bytes)\n";
        } else {
            echo "❌ PDF não encontrado\n";
        }

        // Testar conclusão da ordem
        echo "\n🔄 Testando conclusão da ordem...\n";
        $ordemController = new OrdemServicoController();
        
        // Simular requisição
        $request = new \Illuminate\Http\Request();
        $request->merge(['_token' => csrf_token()]);
        
        // Chamar método concluir
        $response = $ordemController->concluir($ordemServico);
        
        if ($response instanceof \Illuminate\Http\JsonResponse) {
            $data = $response->getData(true);
            echo "📊 Resposta da conclusão:\n";
            echo "- Success: " . ($data['success'] ? 'Sim' : 'Não') . "\n";
            echo "- Mensagem: {$data['message']}\n";
            echo "- Ordem ID: " . ($data['ordem_id'] ?? 'N/A') . "\n";
            echo "- NFe Emitida: " . (isset($data['nfe_emitida']) && $data['nfe_emitida'] ? 'Sim' : 'Não') . "\n";
            
            if (isset($data['download_pdf_url'])) {
                echo "- URL PDF: {$data['download_pdf_url']}\n";
            }
            if (isset($data['download_xml_url'])) {
                echo "- URL XML: {$data['download_xml_url']}\n";
            }
        } else {
            echo "❌ Resposta não é JSON\n";
        }

        // Verificar se a ordem foi marcada como concluída
        $ordemServico->refresh();
        echo "\n📋 Status final da ordem:\n";
        echo "- Status: {$ordemServico->status}\n";
        echo "- NFe Emitida: " . ($ordemServico->nfe_emitida ? 'Sim' : 'Não') . "\n";

    } else {
        echo "❌ Erro ao emitir NFe: {$resultado['message']}\n";
    }

} catch (\Exception $e) {
    echo "❌ Erro durante o teste: " . $e->getMessage() . "\n";
    echo "Arquivo: " . $e->getFile() . "\n";
    echo "Linha: " . $e->getLine() . "\n";
}

echo "\n=== FIM DO TESTE ===\n"; 