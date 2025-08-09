<?php
// Teste simples para verificar se o webhook está acessível
header('Content-Type: application/json');

echo json_encode([
    'success' => true,
    'message' => 'Webhook teste funcionando!',
    'timestamp' => date('Y-m-d H:i:s'),
    'server' => $_SERVER['SERVER_NAME'] ?? 'unknown'
]);
?> 