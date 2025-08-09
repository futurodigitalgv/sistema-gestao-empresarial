<?php

// Script para verificar classes DANFE disponíveis
echo "=== Verificando Classes DANFE Disponíveis ===\n\n";

// Classes para verificar
$classes = [
    'NFePHP\NFe\Danfe',
    'NFePHP\NFe\Danfe\Danfe',
    'NFePHP\NFe\Danfe\DanfeNFe',
    'NFePHP\NFe\Danfe\DanfeNFCe',
    'NFePHP\NFe\Danfe\DanfeNFe\DanfeNFe',
    'NFePHP\NFe\Danfe\DanfeNFe\DanfeNFCe'
];

echo "Verificando classes:\n";
foreach ($classes as $classe) {
    $existe = class_exists($classe);
    echo ($existe ? "✅" : "❌") . " {$classe}\n";
    
    if ($existe) {
        echo "   - Métodos disponíveis:\n";
        $reflection = new ReflectionClass($classe);
        $methods = $reflection->getMethods(ReflectionMethod::IS_PUBLIC);
        foreach ($methods as $method) {
            if (strpos($method->getName(), '__') !== 0) { // Ignorar métodos mágicos
                echo "     • {$method->getName()}\n";
            }
        }
        echo "\n";
    }
}

echo "=== Verificação Concluída ===\n"; 