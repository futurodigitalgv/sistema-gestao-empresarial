<?php
// Teste de comunicação com o microserviço NFe
echo "=== TESTE DE COMUNICAÇÃO COM MICROSERVIÇO NFE ===\n\n";

// URL do microserviço
$microservicoUrl = 'https://31.97.245.161';

echo "🔗 Testando conexão com: {$microservicoUrl}\n\n";

// 1. Teste básico de conectividade
echo "1️⃣ Teste básico de conectividade...\n";
$testUrl = $microservicoUrl . '/api/test';
$response = file_get_contents($testUrl);

if ($response !== false) {
    $data = json_decode($response, true);
    if ($data && isset($data['status']) && $data['status'] === 'ok') {
        echo "✅ Microserviço respondendo: {$data['message']}\n\n";
    } else {
        echo "❌ Resposta inesperada do microserviço\n";
        echo "Resposta: " . $response . "\n\n";
    }
} else {
    echo "❌ Erro ao conectar com o microserviço\n";
    echo "Verifique se o servidor está online\n\n";
}

// 2. Teste da biblioteca NFePHP
echo "2️⃣ Teste da biblioteca NFePHP...\n";
$testNfeUrl = $microservicoUrl . '/api/test-nfephp';
$response = file_get_contents($testNfeUrl);

if ($response !== false) {
    $data = json_decode($response, true);
    if ($data && isset($data['success'])) {
        if ($data['success']) {
            echo "✅ Biblioteca NFePHP funcionando: {$data['message']}\n\n";
        } else {
            echo "❌ Problema com biblioteca NFePHP: {$data['message']}\n\n";
        }
    } else {
        echo "❌ Resposta inesperada do teste NFePHP\n";
        echo "Resposta: " . $response . "\n\n";
    }
} else {
    echo "❌ Erro ao testar biblioteca NFePHP\n\n";
}

// 3. Teste de emissão de NFe de serviço (simulado)
echo "3️⃣ Teste de emissão de NFe de serviço (simulado)...\n";

$dadosTeste = [
    'tipo' => 'servico',
    'ordem_servico_id' => 12,
    'numero_ordem' => 12,
    'cnpj' => '12345678000199',
    'razao_social' => 'EMPRESA TESTE LTDA',
    'nome_fantasia' => 'EMPRESA TESTE',
    'inscricao_estadual' => '123456789',
    'inscricao_municipal' => '123456',
    'cnae' => '6201500',
    'telefone' => '31999999999',
    'endereco' => [
        'logradouro' => 'Rua Teste',
        'numero' => '123',
        'complemento' => 'Sala 1',
        'bairro' => 'Centro',
        'municipio' => 'Belo Horizonte',
        'uf' => 'MG',
        'cep' => '30110000',
        'pais' => 'BR',
        'codigo_ibge' => '3106200'
    ],
    'cliente' => [
        'nome' => 'CLIENTE TESTE',
        'cpf_cnpj' => '12345678901',
        'endereco' => 'Rua Cliente',
        'numero' => '456',
        'complemento' => 'Apto 2',
        'bairro' => 'Bairro Cliente',
        'cidade' => 'Belo Horizonte',
        'estado' => 'MG',
        'cep' => '30120000',
        'telefone' => '31988888888',
        'email' => 'cliente@teste.com'
    ],
    'servico' => [
        'descricao' => 'Manutenção de Celular',
        'valor' => 50.00,
        'observacoes' => 'Teste de emissão'
    ],
    'valor_total' => 50.00
];

$urlEmissao = $microservicoUrl . '/api/emitir-nfe-servico';

// Usar cURL para fazer a requisição POST
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $urlEmissao);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($dadosTeste));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Para teste apenas

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "❌ Erro cURL: {$error}\n\n";
} else {
    echo "📡 Código HTTP: {$httpCode}\n";
    echo "📄 Resposta: {$response}\n\n";
    
    if ($httpCode === 200) {
        $data = json_decode($response, true);
        if ($data && isset($data['success'])) {
            if ($data['success']) {
                echo "✅ NFe emitida com sucesso!\n";
                if (isset($data['data']['chave'])) {
                    echo "🔑 Chave da NFe: {$data['data']['chave']}\n";
                }
            } else {
                echo "❌ Erro na emissão: {$data['message']}\n";
            }
        } else {
            echo "❌ Resposta inválida do servidor\n";
        }
    } else {
        echo "❌ Erro HTTP: {$httpCode}\n";
    }
}

echo "\n=== FIM DO TESTE ===\n"; 