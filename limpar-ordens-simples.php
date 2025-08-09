<?php

/**
 * Script SIMPLES para limpar Ordens de Serviço
 * Versão simplificada para debug
 */

echo "=== LIMPADOR SIMPLES DE ORDENS DE SERVIÇO ===\n";

// Verificar se está sendo executado via CLI
if (php_sapi_name() !== 'cli') {
    die("Este script deve ser executado via linha de comando (CLI)\n");
}

echo "Diretório atual: " . getcwd() . "\n";

// Verificar se o arquivo .env existe
if (!file_exists('.env')) {
    echo "❌ Arquivo .env não encontrado!\n";
    echo "Certifique-se de estar no diretório raiz do projeto Laravel.\n";
    exit(1);
}

echo "✓ Arquivo .env encontrado\n";

// Carregar Laravel
echo "Carregando Laravel...\n";
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "✓ Laravel carregado\n";

// Usar DB
use Illuminate\Support\Facades\DB;

// Testar conexão
echo "Testando conexão com banco...\n";
try {
    DB::connection()->getPdo();
    echo "✓ Conexão OK\n";
} catch (Exception $e) {
    echo "❌ Erro na conexão: " . $e->getMessage() . "\n";
    exit(1);
}

// Verificar tabela
echo "Verificando tabela 'ordem_servicos'...\n";
if (!DB::getSchemaBuilder()->hasTable('ordem_servicos')) {
    echo "❌ Tabela 'ordem_servicos' não encontrada!\n";
    echo "Tabelas disponíveis:\n";
    $tables = DB::select('SHOW TABLES');
    foreach ($tables as $table) {
        $tableName = array_values((array)$table)[0];
        echo "- {$tableName}\n";
    }
    exit(1);
}

echo "✓ Tabela 'ordem_servicos' encontrada\n";

// Contar ordens
$totalOrdens = DB::table('ordem_servicos')->count();
echo "✓ Total de ordens: {$totalOrdens}\n";

if ($totalOrdens === 0) {
    echo "Nenhuma ordem encontrada.\n";
    exit(0);
}

// Mostrar algumas ordens
echo "\n--- Ordens encontradas ---\n";
$ordens = DB::table('ordem_servicos')->select('id', 'cliente_id', 'descricao_servico')->limit(3)->get();
foreach ($ordens as $ordem) {
    echo "- ID: {$ordem->id}, Cliente: {$ordem->cliente_id}\n";
}

// Confirmação
echo "\nDigite 'APAGAR' para remover todas as ordens: ";
$handle = fopen("php://stdin", "r");
$confirmation = trim(fgets($handle));
fclose($handle);

if ($confirmation !== 'APAGAR') {
    echo "Operação cancelada.\n";
    exit(0);
}

// Remover ordens
echo "\nRemovendo ordens...\n";
$removidas = DB::table('ordem_servicos')->delete();
echo "✓ {$removidas} ordens removidas\n";

// Verificar
$restantes = DB::table('ordem_servicos')->count();
echo "✓ Ordens restantes: {$restantes}\n";

if ($restantes === 0) {
    echo "\n🎉 SUCESSO! Todas as ordens foram removidas!\n";
} else {
    echo "\n⚠️  Ainda existem {$restantes} ordens!\n";
}

echo "\nScript finalizado.\n";
?> 