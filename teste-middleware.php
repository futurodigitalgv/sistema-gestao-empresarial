<?php

// Incluir o autoload do Laravel
require_once __DIR__ . '/vendor/autoload.php';

// Inicializar o Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TESTE DO MIDDLEWARE ===\n\n";

// Verificar se a classe existe
if (class_exists('App\Http\Middleware\ModulePermissionMiddleware')) {
    echo "✅ Classe ModulePermissionMiddleware encontrada\n";
} else {
    echo "❌ Classe ModulePermissionMiddleware NÃO encontrada\n";
}

// Verificar se o middleware está registrado
$kernel = app('Illuminate\Contracts\Http\Kernel');
$middlewareAliases = $kernel->getMiddlewareAliases();

echo "\nMiddlewares registrados:\n";
foreach ($middlewareAliases as $alias => $class) {
    echo "- {$alias} => {$class}\n";
}

// Verificar especificamente o module.permission
if (isset($middlewareAliases['module.permission'])) {
    echo "\n✅ Middleware 'module.permission' registrado: {$middlewareAliases['module.permission']}\n";
} else {
    echo "\n❌ Middleware 'module.permission' NÃO registrado\n";
}

echo "\n=== FIM DO TESTE ===\n"; 