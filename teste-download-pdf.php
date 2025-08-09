<?php

// Teste de download de PDF
echo "=== Teste de Download de PDF ===\n\n";

// ID da venda que foi emitida (substitua pelo ID correto)
$vendaId = 239; // Use o ID da venda que foi emitida

echo "Testando download de PDF para venda ID: {$vendaId}\n\n";

// URL local
$urlLocal = "http://minhagestaopro.com/nfe/pdf/{$vendaId}";
echo "URL Local: {$urlLocal}\n";

// URL da VPS
$urlVPS = "https://31.97.245.161/api/nfe/danfe/{$vendaId}";
echo "URL VPS: {$urlVPS}\n\n";

// Teste 1: Conectividade com VPS
echo "1. Testando conectividade com VPS...\n";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $urlVPS);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_HEADER, true);
curl_setopt($ch, CURLOPT_NOBODY, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "❌ ERRO: {$error}\n";
} else {
    echo "✅ HTTP Code: {$httpCode}\n";
    echo "📄 Headers:\n{$response}\n";
}

echo "\n2. Testando download completo da VPS...\n";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $urlVPS);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "❌ ERRO: {$error}\n";
} else {
    echo "✅ HTTP Code: {$httpCode}\n";
    echo "📄 Content-Type: {$contentType}\n";
    echo "📄 Tamanho da resposta: " . strlen($response) . " bytes\n";
    
    if ($httpCode == 200) {
        // Salvar o PDF para teste
        $filename = "teste_pdf_{$vendaId}.pdf";
        file_put_contents($filename, $response);
        echo "✅ PDF salvo como: {$filename}\n";
        
        // Verificar se é realmente um PDF
        if (strpos($response, '%PDF') === 0) {
            echo "✅ Arquivo é um PDF válido\n";
        } else {
            echo "❌ Arquivo não parece ser um PDF\n";
            echo "Primeiros 100 caracteres:\n" . substr($response, 0, 100) . "\n";
        }
    } else {
        echo "❌ Erro HTTP: {$httpCode}\n";
        echo "Resposta: {$response}\n";
    }
}

echo "\n3. Testando rota local...\n";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $urlLocal);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "❌ ERRO: {$error}\n";
} else {
    echo "✅ HTTP Code: {$httpCode}\n";
    echo "📄 Content-Type: {$contentType}\n";
    echo "📄 Tamanho da resposta: " . strlen($response) . " bytes\n";
    
    if ($httpCode != 200) {
        echo "❌ Erro na rota local\n";
        echo "Resposta: {$response}\n";
    }
}

echo "\n=== Teste Concluído ===\n"; 
