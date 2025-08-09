<?php
// Script para encontrar onde está o arquivo da view no servidor
echo "=== ENCONTRANDO ARQUIVO LARAVEL ===\n\n";

// Possíveis locais onde o arquivo pode estar
$possiblePaths = [
    'resources/views/ordens/index.blade.php',
    'app/Http/Controllers/OrdemServicoController.php',
    'public_html/resources/views/ordens/index.blade.php',
    'public_html/app/Http/Controllers/OrdemServicoController.php',
    'sistema/resources/views/ordens/index.blade.php',
    'sistema/app/Http/Controllers/OrdemServicoController.php',
    'public_html/sistema/resources/views/ordens/index.blade.php',
    'public_html/sistema/app/Http/Controllers/OrdemServicoController.php',
    'laravel/resources/views/ordens/index.blade.php',
    'laravel/app/Http/Controllers/OrdemServicoController.php'
];

echo "Verificando possíveis locais...\n\n";

foreach ($possiblePaths as $path) {
    if (file_exists($path)) {
        echo "✅ ENCONTRADO: $path\n";
        echo "   Tamanho: " . filesize($path) . " bytes\n";
        echo "   Última modificação: " . date("Y-m-d H:i:s", filemtime($path)) . "\n";
        
        // Verificar se contém JavaScript
        $content = file_get_contents($path);
        if (strpos($content, 'form-concluir') !== false) {
            echo "   ✅ Contém 'form-concluir'\n";
        } else {
            echo "   ❌ NÃO contém 'form-concluir'\n";
        }
        
        if (strpos($content, 'addEventListener') !== false) {
            echo "   ✅ Contém JavaScript\n";
        } else {
            echo "   ❌ NÃO contém JavaScript\n";
        }
        
        echo "\n";
    } else {
        echo "❌ NÃO ENCONTRADO: $path\n";
    }
}

echo "=== VERIFICANDO ESTRUTURA DE DIRETÓRIOS ===\n\n";

// Verificar estrutura de diretórios
$dirsToCheck = [
    '.',
    '..',
    '../..',
    '../../..',
    'public_html',
    'sistema',
    'laravel'
];

foreach ($dirsToCheck as $dir) {
    if (is_dir($dir)) {
        echo "📁 Diretório existe: $dir\n";
        
        // Listar alguns arquivos para identificar a estrutura
        $files = scandir($dir);
        $laravelFiles = array_filter($files, function($file) {
            return in_array($file, ['artisan', 'composer.json', 'resources', 'app', 'routes', 'public']);
        });
        
        if (!empty($laravelFiles)) {
            echo "   🎯 Parece ser Laravel! Arquivos encontrados: " . implode(', ', $laravelFiles) . "\n";
        }
        
        echo "\n";
    }
}

echo "=== INSTRUÇÕES ===\n\n";
echo "1. Se encontrou o arquivo, atualize-o com o JavaScript\n";
echo "2. Se não encontrou, procure por:\n";
echo "   - Pasta 'resources'\n";
echo "   - Pasta 'app'\n";
echo "   - Arquivo 'artisan'\n";
echo "   - Arquivo 'composer.json'\n";
echo "3. O arquivo deve estar em: resources/views/ordens/index.blade.php\n";
echo "4. Se não encontrar, pode estar em uma estrutura diferente\n";

echo "\n=== FIM ===\n"; 