<?php

/**
 * Script para limpar Ordens de Serviço e seus relatórios
 * 
 * Este script remove:
 * - Todas as ordens de serviço da tabela 'ordens'
 * - Relatórios gerados por essas ordens
 * - Arquivos PDF de orçamentos
 * - NFe relacionadas às ordens
 * 
 * ATENÇÃO: Este script é DESTRUTIVO e não pode ser desfeito!
 */

// Configurações de segurança
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Verificar se está sendo executado via CLI
if (php_sapi_name() !== 'cli') {
    die("Este script deve ser executado via linha de comando (CLI)\n");
}

echo "=== LIMPADOR DE ORDENS DE SERVIÇO ===\n";
echo "ATENÇÃO: Este script irá APAGAR TODAS as ordens de serviço!\n";
echo "Esta ação NÃO PODE ser desfeita!\n\n";

// Confirmação do usuário
echo "Digite 'CONFIRMO' para continuar: ";
$handle = fopen("php://stdin", "r");
$confirmation = trim(fgets($handle));
fclose($handle);

if ($confirmation !== 'CONFIRMO') {
    echo "Operação cancelada pelo usuário.\n";
    exit(0);
}

echo "\nIniciando limpeza...\n";

try {
    // Verificar se estamos no diretório correto
    echo "Diretório atual: " . getcwd() . "\n";
    
    // Verificar se o arquivo .env existe
    if (!file_exists('.env')) {
        echo "❌ Arquivo .env não encontrado!\n";
        echo "Certifique-se de estar no diretório raiz do projeto Laravel.\n";
        exit(1);
    }
    
    echo "✓ Arquivo .env encontrado\n";
    
    // Carregar configurações do Laravel
    echo "Carregando Laravel...\n";
    require_once __DIR__ . '/vendor/autoload.php';
    
    $app = require_once __DIR__ . '/bootstrap/app.php';
    $app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();
    
    echo "✓ Laravel carregado com sucesso\n";
    
    // Usar o Eloquent
    use Illuminate\Support\Facades\DB;
    use Illuminate\Support\Facades\Storage;
    use App\Models\OrdemServico;
    
    // Testar conexão com banco
    echo "Testando conexão com banco de dados...\n";
    try {
        DB::connection()->getPdo();
        echo "✓ Conexão com banco OK\n";
    } catch (Exception $e) {
        echo "❌ Erro na conexão com banco: " . $e->getMessage() . "\n";
        exit(1);
    }
    
    // Verificar se a tabela 'ordens' existe
    echo "Verificando tabela 'ordens'...\n";
    if (!DB::getSchemaBuilder()->hasTable('ordens')) {
        echo "❌ Tabela 'ordens' não encontrada!\n";
        echo "Verificando tabelas disponíveis:\n";
        $tables = DB::select('SHOW TABLES');
        foreach ($tables as $table) {
            $tableName = array_values((array)$table)[0];
            echo "- {$tableName}\n";
        }
        exit(1);
    }
    
    echo "✓ Tabela 'ordens' encontrada\n";
    
    // 1. Contar ordens antes da limpeza
    $totalOrdens = DB::table('ordens')->count();
    echo "✓ Encontradas {$totalOrdens} ordens de serviço\n";
    
    if ($totalOrdens === 0) {
        echo "Nenhuma ordem de serviço encontrada. Nada a limpar.\n";
        exit(0);
    }
    
    // 2. Mostrar algumas ordens para confirmação
    echo "\n--- Ordens encontradas ---\n";
    $ordens = DB::table('ordens')->select('id', 'cliente_id', 'descricao_servico', 'created_at')->limit(5)->get();
    foreach ($ordens as $ordem) {
        echo "- ID: {$ordem->id}, Cliente: {$ordem->cliente_id}, Data: {$ordem->created_at}\n";
    }
    
    // 3. Obter IDs das ordens para limpeza de arquivos
    $ordemIds = DB::table('ordens')->pluck('id')->toArray();
    echo "✓ IDs das ordens: " . implode(', ', $ordemIds) . "\n";
    
    // 4. Limpar arquivos PDF de orçamentos
    echo "\n--- Limpando arquivos PDF ---\n";
    $pdfsRemovidos = 0;
    
    foreach ($ordemIds as $ordemId) {
        $pdfPath = storage_path("app/public/orcamentos/orcamento_{$ordemId}.pdf");
        if (file_exists($pdfPath)) {
            unlink($pdfPath);
            echo "✓ Removido: orcamento_{$ordemId}.pdf\n";
            $pdfsRemovidos++;
        }
        
        // Tentar também no diretório local
        $pdfPathLocal = storage_path("app/orcamentos/orcamento_{$ordemId}.pdf");
        if (file_exists($pdfPathLocal)) {
            unlink($pdfPathLocal);
            echo "✓ Removido: orcamento_{$ordemId}.pdf (local)\n";
            $pdfsRemovidos++;
        }
    }
    
    echo "✓ {$pdfsRemovidos} arquivos PDF removidos\n";
    
    // 5. Limpar NFe relacionadas às ordens (se existirem)
    echo "\n--- Limpando NFe relacionadas ---\n";
    $nfeRemovidas = 0;
    
    foreach ($ordemIds as $ordemId) {
        // NFe no microserviço (VPS)
        $nfeXmlPath = storage_path("app/nfe/nfe_{$ordemId}.xml");
        $nfePdfPath = storage_path("app/nfe/nfe_{$ordemId}.pdf");
        
        if (file_exists($nfeXmlPath)) {
            unlink($nfeXmlPath);
            echo "✓ Removido: nfe_{$ordemId}.xml\n";
            $nfeRemovidas++;
        }
        
        if (file_exists($nfePdfPath)) {
            unlink($nfePdfPath);
            echo "✓ Removido: nfe_{$ordemId}.pdf\n";
            $nfeRemovidas++;
        }
    }
    
    echo "✓ {$nfeRemovidas} arquivos NFe removidos\n";
    
    // 6. Limpar relatórios de vendas/orçamentos (se existirem)
    echo "\n--- Limpando relatórios ---\n";
    $relatoriosRemovidos = 0;
    
    // Verificar se existe tabela de relatórios
    if (DB::getSchemaBuilder()->hasTable('relatorios')) {
        $relatoriosOrdens = DB::table('relatorios')
            ->whereIn('ordem_servico_id', $ordemIds)
            ->delete();
        echo "✓ {$relatoriosOrdens} relatórios removidos da tabela\n";
        $relatoriosRemovidos += $relatoriosOrdens;
    }
    
    // 7. FINALMENTE: Remover as ordens da tabela
    echo "\n--- Removendo ordens da base de dados ---\n";
    
    $ordensRemovidas = DB::table('ordens')->delete();
    echo "✓ {$ordensRemovidas} ordens de serviço removidas da base de dados\n";
    
    // 8. Verificar se foi limpo
    $ordensRestantes = DB::table('ordens')->count();
    echo "\n--- Verificação final ---\n";
    echo "✓ Ordens restantes na base: {$ordensRestantes}\n";
    
    if ($ordensRestantes === 0) {
        echo "\n🎉 LIMPEZA CONCLUÍDA COM SUCESSO!\n";
        echo "✓ Todas as ordens de serviço foram removidas\n";
        echo "✓ Arquivos PDF de orçamentos removidos\n";
        echo "✓ NFe relacionadas removidas\n";
        echo "✓ Relatórios removidos\n";
    } else {
        echo "\n⚠️  ATENÇÃO: Ainda existem {$ordensRestantes} ordens na base!\n";
    }
    
} catch (Exception $e) {
    echo "\n❌ ERRO durante a limpeza:\n";
    echo "Mensagem: " . $e->getMessage() . "\n";
    echo "Arquivo: " . $e->getFile() . "\n";
    echo "Linha: " . $e->getLine() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}

echo "\nScript finalizado.\n";
?> 