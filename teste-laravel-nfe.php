<?php
// Script para testar se o JavaScript está funcionando na aplicação Laravel
echo "=== TESTE JAVASCRIPT LARAVEL NFE ===\n\n";

// Verificar se o arquivo da view existe
$viewFile = 'resources/views/ordens/index.blade.php';
if (file_exists($viewFile)) {
    echo "✅ Arquivo da view encontrado: $viewFile\n";
    
    // Verificar se contém as classes necessárias
    $content = file_get_contents($viewFile);
    
    $checks = [
        'form-concluir' => 'Formulário de conclusão',
        'btn-concluir' => 'Botão de conclusão',
        'form-forcar-nfe' => 'Formulário forçar NFe',
        'btn-forcar-nfe' => 'Botão forçar NFe',
        'data-ordem-id' => 'Atributo data-ordem-id',
        'addEventListener' => 'JavaScript addEventListener',
        'fetch(' => 'Requisição fetch',
        'X-CSRF-TOKEN' => 'Token CSRF',
        'window.location.href' => 'Redirecionamento',
        'downloadFile' => 'Função de download'
    ];
    
    foreach ($checks as $search => $description) {
        if (strpos($content, $search) !== false) {
            echo "✅ $description encontrado\n";
        } else {
            echo "❌ $description NÃO encontrado\n";
        }
    }
    
    // Verificar se o layout tem o meta CSRF
    $layoutFile = 'resources/views/layouts/painel.blade.php';
    if (file_exists($layoutFile)) {
        $layoutContent = file_get_contents($layoutFile);
        if (strpos($layoutContent, 'csrf-token') !== false) {
            echo "✅ Meta tag CSRF encontrada no layout\n";
        } else {
            echo "❌ Meta tag CSRF NÃO encontrada no layout\n";
        }
    } else {
        echo "❌ Arquivo de layout não encontrado: $layoutFile\n";
    }
    
} else {
    echo "❌ Arquivo da view não encontrado: $viewFile\n";
}

echo "\n=== VERIFICAÇÕES ADICIONAIS ===\n";

// Verificar se as rotas existem
$routesFile = 'routes/web.php';
if (file_exists($routesFile)) {
    $routesContent = file_get_contents($routesFile);
    
    $routeChecks = [
        'ordens.concluir' => 'Rota de conclusão',
        'ordens.forcarGerarNFe' => 'Rota forçar NFe',
        'nfe.pdf' => 'Rota download PDF',
        'nfe.xml' => 'Rota download XML'
    ];
    
    foreach ($routeChecks as $search => $description) {
        if (strpos($routesContent, $search) !== false) {
            echo "✅ $description encontrada\n";
        } else {
            echo "❌ $description NÃO encontrada\n";
        }
    }
} else {
    echo "❌ Arquivo de rotas não encontrado: $routesFile\n";
}

echo "\n=== INSTRUÇÕES PARA TESTE ===\n";
echo "1. Acesse a aplicação Laravel: https://minhagestaopro.com/ordens\n";
echo "2. Abra o console do navegador (F12)\n";
echo "3. Procure por mensagens como:\n";
echo "   - '=== SCRIPT NFE CARREGADO ==='\n";
echo "   - 'DOM carregado, inicializando scripts NFe...'\n";
echo "   - 'Formulários de conclusão encontrados: X'\n";
echo "4. Clique em 'Concluir' em uma ordem\n";
echo "5. Verifique se aparece:\n";
echo "   - 'Formulário submetido!'\n";
echo "   - 'Fazendo requisição AJAX...'\n";
echo "   - 'Dados recebidos:'\n";
echo "6. Se não aparecer, o JavaScript não está funcionando\n";

echo "\n=== POSSÍVEIS PROBLEMAS ===\n";
echo "1. JavaScript desabilitado no navegador\n";
echo "2. Erro de sintaxe no JavaScript\n";
echo "3. Conflito com outros scripts\n";
echo "4. Cache do navegador (Ctrl+F5)\n";
echo "5. Arquivo não foi enviado corretamente\n";

echo "\n=== SOLUÇÃO RÁPIDA ===\n";
echo "Se o JavaScript não funcionar:\n";
echo "1. Limpe o cache do navegador (Ctrl+Shift+Delete)\n";
echo "2. Recarregue a página (Ctrl+F5)\n";
echo "3. Verifique se o arquivo foi enviado para o servidor\n";
echo "4. Teste em outro navegador\n";

echo "\n=== FIM DO TESTE ===\n"; 