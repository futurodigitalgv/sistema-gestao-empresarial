<?php

// Teste de emissão de NFe diretamente na VPS
echo "=== Teste de Emissão de NFe na VPS ===\n\n";

// Dados de teste
$dados = [
    'venda_id' => 999,
    'id' => 999,
    'numero_venda' => 999,
    'cnpj' => '56251644000107',
    'razao_social' => 'Davy Perereira Andrade',
    'nome_fantasia' => 'Futuro Digital Solução em Celulares',
    'inscricao_estadual' => '49594850000',
    'inscricao_municipal' => '',
    'cnae' => '4751201',
    'telefone' => '31999999999',
    'endereco' => [
        'logradouro' => 'Rua Teste',
        'numero' => '123',
        'complemento' => '',
        'bairro' => 'Centro',
        'municipio' => 'Belo Horizonte',
        'uf' => 'MG',
        'cep' => '30110000',
        'pais' => 'Brasil',
        'codigo_ibge' => '3106200'
    ],
    'cliente' => [
        'nome' => 'Cliente Teste',
        'cpf_cnpj' => '11627976655',
        'endereco' => 'Rua Cliente',
        'numero' => '456',
        'complemento' => '',
        'bairro' => 'Bairro Cliente',
        'cidade' => 'Belo Horizonte',
        'estado' => 'MG',
        'cep' => '30120000',
        'telefone' => '31988888888',
        'email' => 'cliente@teste.com'
    ],
    'itens' => [
        [
            'produto_id' => 1,
            'nome' => 'Produto Teste',
            'quantidade' => 1,
            'preco_unitario' => 20.00,
            'subtotal' => 20.00,
            'ncm' => '85171200',
            'cfop' => '5102',
            'unidade' => 'UN'
        ]
    ],
    'valor_total' => 20.00,
    'desconto_valor' => 0.00,
    'tipo_pagamento' => 'Dinheiro'
];

echo "Dados de teste preparados\n";
echo "CNPJ: {$dados['cnpj']}\n";
echo "Razão Social: {$dados['razao_social']}\n";
echo "Valor Total: R$ {$dados['valor_total']}\n\n";

// Incluir autoload do Laravel
require_once 'vendor/autoload.php';

// Carregar configuração do Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "Laravel carregado\n";

// Instanciar o NFeService
$nfeService = new \App\Services\NFeService();

echo "NFeService instanciado\n\n";

// Simular certificado
$dados['certificado_path'] = '/var/www/microservico-nfe/storage/certificados/5_686868350f2d7.pfx';
$dados['senha_certificado'] = 'Davy1009+';

echo "Iniciando emissão de NFe...\n";

try {
    $resultado = $nfeService->emitirNFe($dados);
    
    echo "=== Resultado da Emissão ===\n";
    echo "Success: " . ($resultado['success'] ? 'true' : 'false') . "\n";
    echo "Message: " . $resultado['message'] . "\n";
    
    if (isset($resultado['chave'])) {
        echo "Chave: " . $resultado['chave'] . "\n";
    }
    
    if (isset($resultado['pdf_url'])) {
        echo "PDF URL: " . $resultado['pdf_url'] . "\n";
    }
    
} catch (Exception $e) {
    echo "Erro na emissão: " . $e->getMessage() . "\n";
    echo "Arquivo: " . $e->getFile() . "\n";
    echo "Linha: " . $e->getLine() . "\n";
}

echo "\n=== Teste Concluído ===\n"; 