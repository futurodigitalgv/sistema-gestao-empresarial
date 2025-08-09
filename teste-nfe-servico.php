<?php
// Script de teste para NFe de serviço
echo "=== TESTE DE NFE DE SERVIÇO ===\n";

// Dados de teste
$dados = [
    'tipo' => 'servico',
    'ordem_servico_id' => 1,
    'numero_ordem' => 1,
    'cnpj' => '56251644000107',
    'razao_social' => 'Davy Perereira Andrade',
    'nome_fantasia' => 'Futuro Digital Solução em Celuares',
    'inscricao_estadual' => '49594850000',
    'inscricao_municipal' => '123456',
    'cnae' => '6201500',
    'telefone' => '33999957080',
    'endereco' => [
        'logradouro' => 'R. Santo Onofre',
        'numero' => '12',
        'complemento' => '',
        'bairro' => 'Vila Mariana',
        'municipio' => 'Governador Valadares',
        'uf' => 'MG',
        'cep' => '35012130',
        'pais' => 'Brasil',
        'codigo_ibge' => '3127701'
    ],
    'cliente' => [
        'nome' => 'Cliente Teste',
        'cpf_cnpj' => '11627976655',
        'endereco' => 'Rua Teste',
        'numero' => '123',
        'complemento' => '',
        'bairro' => 'Centro',
        'cidade' => 'Governador Valadares',
        'estado' => 'MG',
        'cep' => '35000000',
        'telefone' => '33999999999',
        'email' => 'cliente@teste.com'
    ],
    'servico' => [
        'descricao' => 'Manutenção de celular - Troca de tela',
        'valor' => 150.00,
        'observacoes' => 'Serviço realizado com sucesso'
    ],
    'valor_total' => 150.00
];

echo "Dados preparados para teste:\n";
echo "- Ordem de Serviço ID: " . $dados['ordem_servico_id'] . "\n";
echo "- Cliente: " . $dados['cliente']['nome'] . "\n";
echo "- Serviço: " . $dados['servico']['descricao'] . "\n";
echo "- Valor: R$ " . number_format($dados['servico']['valor'], 2, ',', '.') . "\n\n";

// Configurar cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://31.97.245.161/api/emitir-nfe-servico');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($dados));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Accept: application/json'
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 60);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

echo "Enviando requisição para VPS...\n";

// Executar requisição
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);

curl_close($ch);

echo "Código HTTP: " . $httpCode . "\n";

if ($error) {
    echo "Erro cURL: " . $error . "\n";
    exit(1);
}

if ($httpCode === 0) {
    echo "ERRO: VPS offline ou inacessível\n";
    echo "Verifique se a VPS está rodando em https://31.97.245.161\n";
    exit(1);
}

echo "Resposta da VPS:\n";
echo $response . "\n\n";

// Decodificar resposta
$resultado = json_decode($response, true);

if ($resultado) {
    if ($resultado['success']) {
        echo "✅ SUCESSO: NFe de serviço emitida!\n";
        echo "- Chave: " . ($resultado['data']['chave'] ?? 'N/A') . "\n";
        echo "- Mensagem: " . $resultado['message'] . "\n";
        
        // URLs para download
        $ordemId = $dados['ordem_servico_id'];
        echo "\n📥 URLs para download:\n";
        echo "- PDF: https://31.97.245.161/api/nfe/danfe/{$ordemId}\n";
        echo "- XML: https://31.97.245.161/api/nfe/xml/{$ordemId}\n";
    } else {
        echo "❌ ERRO: " . $resultado['message'] . "\n";
    }
} else {
    echo "❌ ERRO: Resposta inválida da VPS\n";
    echo "Resposta bruta: " . $response . "\n";
}

echo "\n=== FIM DO TESTE ===\n";
?> 