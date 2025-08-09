<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificando Pagamento - Minha Gestão Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta http-equiv="refresh" content="5;url={{ route('credenciais.verificarPagamento', $credencial->id) }}">
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-md mx-auto bg-white rounded-lg shadow-lg p-6">
            <div class="text-center">
                <div class="mb-4">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500 mx-auto"></div>
                </div>
                
                <h1 class="text-2xl font-bold text-gray-800 mb-4">
                    Verificando Pagamento
                </h1>
                
                <p class="text-gray-600 mb-6">
                    Estamos verificando seu pagamento. Por favor, aguarde...
                </p>

                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                        <span class="text-blue-700 text-sm">
                            Esta página será atualizada automaticamente em 5 segundos.
                        </span>
                    </div>
                </div>

                <div class="space-y-3">
                    <a href="{{ route('credenciais.verificarPagamento', $credencial->id) }}" 
                       class="block w-full bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded-lg transition duration-200 text-center">
                        <i class="fas fa-sync-alt mr-2"></i>
                        Verificar Agora
                    </a>
                    
                    <a href="{{ route('credenciais.renovar', $credencial->id) }}" 
                       class="block w-full bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded-lg transition duration-200 text-center">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Voltar para Renovação
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>