<?php

echo "=== Teste Simples de Conectividade ===\n\n";

// Teste 1: Conectividade básica
echo "1. Testando conectividade básica...\n";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://31.97.245.161/api/test');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "❌ ERRO: {$error}\n";
} else {
    echo "✅ HTTP Code: {$httpCode}\n";
    echo "📄 Resposta: {$response}\n";
}

echo "\n2. Testando endpoint de emissão...\n";

// Teste 2: Endpoint de emissão
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://31.97.245.161/api/emitir-nfe');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['test' => 'data']));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "❌ ERRO: {$error}\n";
} else {
    echo "✅ HTTP Code: {$httpCode}\n";
    echo "📄 Resposta: {$response}\n";
}

echo "\n=== Teste Concluído ===\n"; 
