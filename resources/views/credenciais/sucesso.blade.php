<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento Processado - Minha Gestão Pro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-md mx-auto bg-white rounded-lg shadow-lg p-6">
            <div class="text-center">
                <div class="mb-4">
                    <i class="fas fa-check-circle text-6xl text-green-500"></i>
                </div>
                
                <h1 class="text-2xl font-bold text-gray-800 mb-4">
                    Pagamento Processado!
                </h1>
                
                <p class="text-gray-600 mb-6">
                    Seu pagamento foi processado com sucesso. Estamos verificando a confirmação...
                </p>

                <div id="status-container" class="mb-6">
                    <div class="flex items-center justify-center mb-4">
                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
                        <span class="ml-3 text-blue-600">Verificando pagamento...</span>
                    </div>
                    
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                            <span class="text-blue-700 text-sm">
                                Esta verificação pode levar alguns segundos. Não feche esta página.
                            </span>
                        </div>
                    </div>
                </div>

                <div id="success-container" class="hidden mb-6">
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-500 mr-2"></i>
                            <span class="text-green-700 font-semibold">
                                Pagamento confirmado! Sua credencial foi ativada.
                            </span>
                        </div>
                    </div>
                </div>

                <div id="error-container" class="hidden mb-6">
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                            <span class="text-red-700" id="error-message">
                                Erro ao verificar pagamento.
                            </span>
                        </div>
                    </div>
                </div>

                <div class="space-y-3">
                    <button id="verificar-btn" onclick="verificarPagamento()" 
                            class="w-full bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-4 rounded-lg transition duration-200">
                        <i class="fas fa-sync-alt mr-2"></i>
                        Verificar Agora
                    </button>
                    
                    <a href="{{ route('credenciais.renovar', $credencial->id) }}" 
                       class="block w-full bg-gray-500 hover:bg-gray-600 text-white font-semibold py-2 px-4 rounded-lg transition duration-200 text-center">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Voltar para Renovação
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        let tentativas = 0;
        const maxTentativas = 30; // 2.5 minutos (30 * 5 segundos)
        let intervalId;

        function verificarPagamento() {
            tentativas = 0;
            iniciarVerificacao();
        }

        function iniciarVerificacao() {
            // Mostrar status de verificação
            document.getElementById('status-container').classList.remove('hidden');
            document.getElementById('success-container').classList.add('hidden');
            document.getElementById('error-container').classList.add('hidden');
            document.getElementById('verificar-btn').disabled = true;

            // Iniciar verificação automática
            intervalId = setInterval(verificarStatus, 5000); // Verificar a cada 5 segundos
            verificarStatus(); // Primeira verificação imediata
        }

        function verificarStatus() {
            tentativas++;
            
            // Verificação simples - recarregar a página
            window.location.reload();
        }

        // Iniciar verificação automaticamente quando a página carregar
        document.addEventListener('DOMContentLoaded', function() {
            iniciarVerificacao();
        });
    </script>
</body>
</html> 