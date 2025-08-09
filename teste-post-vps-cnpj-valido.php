<?php
$url = 'http://31.97.245.161/api/emitir-nfe-servico';

// Payload com CNPJ VÁLIDO para teste
$data = [
    'tipo' => 'servico',
    'ordem_servico_id' => 9999,
    'numero_ordem' => 9999,
    'cnpj' => '56251644000107', // CNPJ do certificado!
    'razao_social' => 'Davy Perereira Andrade',
    'nome_fantasia' => 'Futuro Digital Solução em Celuares',
    'inscricao_estadual' => 'ISENTO',
    'inscricao_municipal' => '123456',
    'cnae' => '6201500',
    'telefone' => '33999957080',
    'endereco' => [
        'logradouro' => 'R. Santo Onofre',
        'numero' => '12',
        'complemento' => 'Sala 1',
        'bairro' => 'Vila Mariana',
        'municipio' => 'Governador Valadares',
        'uf' => 'MG',
        'cep' => '35012130',
        'pais' => 'Brasil',
        'codigo_ibge' => '3127701'
    ],
    'cliente' => [
        'nome' => 'NF-E EMITIDA EM AMBIENTE DE HOMOLOGACAO - SEM VALOR FISCAL',
        'cpf_cnpj' => '00000000000191', // CNPJ válido para homologação
        'endereco' => [
            'logradouro' => 'Rua do Cliente',
            'numero' => '456',
            'complemento' => 'Apto 2',
            'bairro' => 'Vila Nova',
            'municipio' => 'São Paulo',
            'uf' => 'SP',
            'cep' => '01234000',
            'pais' => 'Brasil',
            'codigo_ibge' => '3550308'
        ],
        'telefone' => '11888888888',
        'email' => 'cliente@teste.com'
    ],
    'servico' => [
        'descricao' => 'Serviço de teste para validação da API',
        'valor' => 100.00,
        'observacoes' => 'Teste de emissão de NFe de serviço'
    ],
    'valor_total' => 100.00
];

// DEBUG: Veja o payload antes de enviar
echo "==== PAYLOAD ENVIADO ====\n";
print_r($data);
echo "=========================\n\n";

$options = [
    'http' => [
        'header'  => "Content-type: application/json\r\n",
        'method'  => 'POST',
        'content' => json_encode($data),
        'timeout' => 30
    ]
];

$context = stream_context_create($options);
$result = @file_get_contents($url, false, $context);

echo $result;
?> 