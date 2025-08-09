<?php

// Teste de comunicação com microserviço NFe
echo "=== Teste de Comunicação com Microserviço NFe ===\n\n";

// URL do microserviço na VPS
$url = 'https://31.97.245.161/api/emitir-nfe';

// Dados de teste
$dados = [
    'venda_id' => time() % 999999,
    'id' => time() % 999999,
    'numero_venda' => time() % 999999,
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

echo "URL do microserviço: {$url}\n";
echo "Dados preparados para envio\n\n";

// Configurar cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($dados));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 60);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

echo "Enviando requisição...\n";

// Executar requisição
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);

echo "=== Resultado da Requisição ===\n";
echo "HTTP Code: {$httpCode}\n";

if ($error) {
    echo "Erro cURL: {$error}\n";
} else {
    echo "Resposta recebida\n";
    echo "Tamanho da resposta: " . strlen($response) . " bytes\n\n";
    
    // Decodificar resposta
    $resultado = json_decode($response, true);
    
    if ($resultado) {
        echo "=== Resposta Decodificada ===\n";
        echo "Success: " . (isset($resultado['success']) ? ($resultado['success'] ? 'true' : 'false') : 'não informado') . "\n";
        echo "Message: " . (isset($resultado['message']) ? $resultado['message'] : 'não informado') . "\n";
        
        if (isset($resultado['chave'])) {
            echo "Chave: " . $resultado['chave'] . "\n";
        }
        
        if (isset($resultado['pdf_url'])) {
            echo "PDF URL: " . $resultado['pdf_url'] . "\n";
        }
        
        if (isset($resultado['xml_url'])) {
            echo "XML URL: " . $resultado['xml_url'] . "\n";
        }
        
        // Mostrar resposta completa se houver erro
        if (isset($resultado['success']) && !$resultado['success']) {
            echo "\nResposta completa:\n";
            print_r($resultado);
        }
    } else {
        echo "Erro ao decodificar JSON\n";
        echo "Resposta bruta:\n";
        echo $response . "\n";
    }
}

curl_close($ch);

echo "\n=== Teste Concluído ===\n"; 
