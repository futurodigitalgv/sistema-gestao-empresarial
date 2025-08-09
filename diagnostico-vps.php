<?php

echo "=== DIAGNÓSTICO DE CONECTIVIDADE COM VPS ===\n\n";

// Configurações da VPS
$vpsUrl = 'http://31.97.245.161';
$timeout = 10;

echo "🔍 Testando conectividade com a VPS...\n";
echo "   URL: {$vpsUrl}\n";
echo "   Timeout: {$timeout}s\n\n";

// 1. Teste de conectividade básica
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

// 2. Teste HTTP GET
echo "\n2️⃣ Teste HTTP GET:\n";
$context = stream_context_create([
    'http' => [
        'timeout' => $timeout,
        'method' => 'GET',
        'header' => [
            'User-Agent: Sistema-Gestao/1.0',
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

// 3. Teste de DNS
echo "\n3️⃣ Teste de resolução DNS:\n";
$ip = gethostbyname('31.97.245.161');
if ($ip === '31.97.245.161') {
    echo "   ✅ IP válido\n";
} else {
    echo "   ❌ Problema na resolução DNS\n";
}

// 4. Teste de porta específica
echo "\n4️⃣ Teste de porta 80:\n";
$connection = @fsockopen('31.97.245.161', 80, $errno, $errstr, 5);
if ($connection) {
    echo "   ✅ Porta 80 acessível\n";
    fclose($connection);
} else {
    echo "   ❌ Porta 80 bloqueada: {$errstr}\n";
}

// 5. Teste de porta 443 (HTTPS)
echo "\n5️⃣ Teste de porta 443 (HTTPS):\n";
$connection = @fsockopen('31.97.245.161', 443, $errno, $errstr, 5);
if ($connection) {
    echo "   ✅ Porta 443 acessível\n";
    fclose($connection);
} else {
    echo "   ❌ Porta 443 bloqueada: {$errstr}\n";
}

// 6. Verificar configurações do sistema
echo "\n6️⃣ Configurações do sistema:\n";
echo "   PHP Version: " . PHP_VERSION . "\n";
echo "   allow_url_fopen: " . (ini_get('allow_url_fopen') ? '✅ Habilitado' : '❌ Desabilitado') . "\n";
echo "   curl: " . (function_exists('curl_init') ? '✅ Disponível' : '❌ Não disponível') . "\n";

// 7. Teste com cURL (se disponível)
if (function_exists('curl_init')) {
    echo "\n7️⃣ Teste com cURL:\n";
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $vpsUrl . '/api/health');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
    curl_setopt($ch, CURLOPT_USERAGENT, 'Sistema-Gestao/1.0');
    
    $startTime = microtime(true);
    $response = curl_exec($ch);
    $endTime = microtime(true);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($response !== false) {
        $responseTime = round(($endTime - $startTime) * 1000, 2);
        echo "   ✅ cURL funcionou em {$responseTime}ms\n";
        echo "   📊 HTTP Code: {$httpCode}\n";
        echo "   📄 Resposta: " . substr($response, 0, 200) . "...\n";
    } else {
        echo "   ❌ cURL falhou: {$error}\n";
    }
}

// 8. Verificar firewall/proxy
echo "\n8️⃣ Verificações de rede:\n";
echo "   Gateway padrão: ";
$gateway = shell_exec('route print | findstr "0.0.0.0" 2>nul');
if ($gateway) {
    echo "✅ Configurado\n";
} else {
    echo "❌ Não encontrado\n";
}

echo "\n=== FIM DO DIAGNÓSTICO ===\n";
echo "\n💡 Próximos passos:\n";
echo "1. Se a conectividade básica falhar, verifique:\n";
echo "   - Firewall do servidor local\n";
echo "   - Configurações de proxy\n";
echo "   - Status da VPS\n";
echo "2. Se HTTP falhar mas conectividade básica funcionar:\n";
echo "   - Verifique se o serviço web na VPS está rodando\n";
echo "   - Verifique logs da VPS\n";
echo "3. Se tudo funcionar mas NFe falhar:\n";
echo "   - Verifique logs da aplicação na VPS\n";
echo "   - Verifique configurações do microserviço\n"; 