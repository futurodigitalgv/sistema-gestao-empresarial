<?php

echo "=== TESTE DE CONECTIVIDADE VPS - HOSTGATOR ===\n\n";

// Configurações da VPS
$vpsUrl = 'http://31.97.245.161';
$timeout = 30;

echo "🔍 Testando conectividade com a VPS do Hostgator...\n";
echo "   URL: {$vpsUrl}\n";
echo "   Timeout: {$timeout}s\n\n";

// 1. Teste básico de conectividade
echo "1️⃣ Teste de conectividade básica:\n";
$startTime = microtime(true);
$connection = @fsockopen('31.97.245.161', 80, $errno, $errstr, $timeout);
$endTime = microtime(true);

if ($connection) {
    $responseTime = round(($endTime - $startTime) * 1000, 2);
    echo "   ✅ Conexão estabelecida em {$responseTime}ms\n";
    fclose($connection);
} else {
    echo "   ❌ Falha na conexão: {$errstr} (Código: {$errno})\n";
}

// 2. Teste HTTP com file_get_contents
echo "\n2️⃣ Teste HTTP com file_get_contents:\n";
$context = stream_context_create([
    'http' => [
        'timeout' => $timeout,
        'method' => 'GET',
        'header' => [
            'User-Agent: Sistema-Gestao-Hostgator/1.0',
            'Accept: application/json'
        ]
    ]
]);

$startTime = microtime(true);
$response = @file_get_contents($vpsUrl . '/api/health', false, $context);
$endTime = microtime(true);

if ($response !== false) {
    $responseTime = round(($endTime - $startTime) * 1000, 2);
    echo "   ✅ Resposta HTTP recebida em {$responseTime}ms\n";
    echo "   📄 Conteúdo: " . substr($response, 0, 200) . "...\n";
} else {
    echo "   ❌ Falha na requisição HTTP\n";
    $error = error_get_last();
    if ($error) {
        echo "   📝 Erro: " . $error['message'] . "\n";
    }
}

// 3. Teste específico da API de NFe
echo "\n3️⃣ Teste da API de NFe:\n";
$startTime = microtime(true);
$response = @file_get_contents($vpsUrl . '/api/emitir-nfe-servico', false, $context);
$endTime = microtime(true);

if ($response !== false) {
    $responseTime = round(($endTime - $startTime) * 1000, 2);
    echo "   ✅ API de NFe respondeu em {$responseTime}ms\n";
    echo "   📄 Resposta: " . substr($response, 0, 200) . "...\n";
} else {
    echo "   ❌ API de NFe não respondeu\n";
    $error = error_get_last();
    if ($error) {
        echo "   📝 Erro: " . $error['message'] . "\n";
    }
}

// 4. Teste com cURL (se disponível)
if (function_exists('curl_init')) {
    echo "\n4️⃣ Teste com cURL:\n";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $vpsUrl . '/api/health');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Sistema-Gestao-Hostgator/1.0');
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    
    $startTime = microtime(true);
    $response = curl_exec($ch);
    $endTime = microtime(true);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    $info = curl_getinfo($ch);
    curl_close($ch);
    
    if ($response !== false) {
        $responseTime = round(($endTime - $startTime) * 1000, 2);
        echo "   ✅ cURL funcionou em {$responseTime}ms\n";
        echo "   📊 HTTP Code: {$httpCode}\n";
        echo "   📊 Tempo de conexão: " . round($info['connect_time'] * 1000, 2) . "ms\n";
        echo "   📊 Tempo total: " . round($info['total_time'] * 1000, 2) . "ms\n";
        echo "   📄 Resposta: " . substr($response, 0, 200) . "...\n";
    } else {
        echo "   ❌ cURL falhou: {$error}\n";
    }
}

// 5. Teste de ping
echo "\n5️⃣ Teste de ping:\n";
$startTime = microtime(true);
$pingResult = shell_exec("ping -c 3 31.97.245.161 2>&1");
$endTime = microtime(true);

if (strpos($pingResult, '3 packets transmitted') !== false) {
    echo "   ✅ Ping funcionou\n";
    echo "   📄 Resultado: " . substr($pingResult, 0, 300) . "...\n";
} else {
    echo "   ❌ Ping falhou\n";
    echo "   📄 Resultado: " . substr($pingResult, 0, 200) . "...\n";
}

// 6. Verificar configurações do PHP
echo "\n6️⃣ Configurações do PHP no Hostgator:\n";
echo "   PHP Version: " . PHP_VERSION . "\n";
echo "   allow_url_fopen: " . (ini_get('allow_url_fopen') ? '✅ Habilitado' : '❌ Desabilitado') . "\n";
echo "   curl: " . (function_exists('curl_init') ? '✅ Disponível' : '❌ Não disponível') . "\n";
echo "   max_execution_time: " . ini_get('max_execution_time') . "s\n";
echo "   memory_limit: " . ini_get('memory_limit') . "\n";

// 7. Teste de timeout específico
echo "\n7️⃣ Teste de timeout:\n";
$context = stream_context_create([
    'http' => [
        'timeout' => 5, // Timeout curto para teste
        'method' => 'GET'
    ]
]);

$startTime = microtime(true);
$response = @file_get_contents($vpsUrl . '/api/health', false, $context);
$endTime = microtime(true);

if ($response !== false) {
    $responseTime = round(($endTime - $startTime) * 1000, 2);
    echo "   ✅ Resposta rápida em {$responseTime}ms\n";
} else {
    echo "   ❌ Timeout ou erro de conexão\n";
}

echo "\n=== ANÁLISE DOS RESULTADOS ===\n\n";

if (function_exists('curl_init')) {
    echo "💡 Recomendações:\n";
    echo "1. Se cURL funcionar mas file_get_contents falhar:\n";
    echo "   - Use cURL em vez de file_get_contents\n";
    echo "   - Verifique configurações de allow_url_fopen\n\n";
    
    echo "2. Se ambos falharem:\n";
    echo "   - VPS pode estar offline\n";
    echo "   - Firewall pode estar bloqueando\n";
    echo "   - Problema de rede entre Hostgator e VPS\n\n";
    
    echo "3. Se funcionar mas for lento:\n";
    echo "   - Aumente timeout no código\n";
    echo "   - Considere usar cache\n\n";
}

echo "=== FIM DO TESTE ===\n"; 