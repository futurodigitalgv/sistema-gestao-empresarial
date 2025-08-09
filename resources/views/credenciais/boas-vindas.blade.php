<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bem-vindo ao Sistema de Gestão</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-green-100 via-white to-blue-100 min-h-screen">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="max-w-4xl w-full space-y-8">
            <!-- Header -->
            <div class="text-center">
                <div class="mb-6">
                    <i class="fas fa-check-circle text-6xl text-green-500 mb-4"></i>
                    <h1 class="text-4xl font-extrabold text-gray-900 mb-2">🎉 Parabéns!</h1>
                    <h2 class="text-2xl font-bold text-indigo-700">Sua empresa foi cadastrada com sucesso!</h2>
                </div>
                
                <!-- Card de Boas-vindas -->
                <div class="bg-white rounded-2xl shadow-2xl p-8 mb-8">
                    <div class="text-center mb-6">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $credencial->nome_fantasia ?: $credencial->razao_social }}</h3>
                        <p class="text-gray-600">Sua empresa agora tem acesso completo ao sistema!</p>
                    </div>
                    
                    <!-- Card do Período Gratuito -->
                    <div class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-6 text-white mb-6">
                        <div class="flex items-center justify-center mb-4">
                            <i class="fas fa-gift text-3xl mr-3"></i>
                            <h4 class="text-xl font-bold">7 DIAS GRÁTIS</h4>
                        </div>
                        <p class="text-center text-green-100 mb-4">
                            Você ganhou <strong>7 dias de teste gratuito</strong> para experimentar todas as funcionalidades do sistema!
                        </p>
                        <div class="text-center">
                            <p class="text-sm text-green-100">
                                <i class="fas fa-calendar-alt mr-2"></i>
                                <strong>{{ $diasRestantes }} dias restantes</strong> no seu período gratuito
                            </p>
                            <p class="text-xs text-green-200 mt-1">
                                Expira em: {{ \Carbon\Carbon::parse($credencial->data_expiracao)->format('d/m/Y') }}
                            </p>
                        </div>
                    </div>
                    
                    <!-- Botões de Ação -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <a href="{{ route('login') }}" class="flex items-center justify-center px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition duration-200 font-semibold">
                            <i class="fas fa-sign-in-alt mr-2"></i>
                            Acessar o Sistema
                        </a>
                        <a href="{{ route('credenciais.planos', $credencial->id) }}" class="flex items-center justify-center px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition duration-200 font-semibold">
                            <i class="fas fa-credit-card mr-2"></i>
                            Ver Planos
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Seção de Planos -->
            <div class="bg-white rounded-2xl shadow-2xl p-8">
                <div class="text-center mb-8">
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">📋 Nossos Planos</h3>
                    <p class="text-gray-600">Após o período gratuito, escolha o plano ideal para sua empresa</p>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Plano Mensal -->
                    <div class="bg-white border-2 border-gray-200 rounded-xl p-6 text-center hover:border-indigo-300 transition duration-200">
                        <div class="mb-4">
                            <i class="fas fa-calendar-day text-3xl text-indigo-600 mb-2"></i>
                            <h4 class="text-lg font-bold text-gray-900">Mensal</h4>
                        </div>
                        <div class="mb-4">
                            <p class="text-3xl font-bold text-indigo-600">R$ 50</p>
                            <p class="text-sm text-gray-600">por mês</p>
                        </div>
                        <ul class="text-sm text-gray-600 mb-6 space-y-2">
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Acesso completo</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Suporte por email</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Atualizações gratuitas</li>
                        </ul>
                        <a href="{{ route('credenciais.planos', $credencial->id) }}" class="block w-full py-2 px-4 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition duration-200 font-semibold">
                            Escolher
                        </a>
                    </div>
                    
                    <!-- Plano Semestral -->
                    <div class="bg-white border-2 border-indigo-300 rounded-xl p-6 text-center relative">
                        <div class="absolute -top-3 left-1/2 transform -translate-x-1/2">
                            <span class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-bold">MAIS POPULAR</span>
                        </div>
                        <div class="mb-4">
                            <i class="fas fa-calendar-week text-3xl text-indigo-600 mb-2"></i>
                            <h4 class="text-lg font-bold text-gray-900">Semestral</h4>
                        </div>
                        <div class="mb-4">
                            <p class="text-3xl font-bold text-indigo-600">R$ 270</p>
                            <p class="text-sm text-gray-600">por 6 meses</p>
                            <p class="text-xs text-green-600 font-semibold">Economia de R$ 30</p>
                        </div>
                        <ul class="text-sm text-gray-600 mb-6 space-y-2">
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Acesso completo</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Suporte prioritário</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Atualizações gratuitas</li>
                        </ul>
                        <a href="{{ route('credenciais.planos', $credencial->id) }}" class="block w-full py-2 px-4 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition duration-200 font-semibold">
                            Escolher
                        </a>
                    </div>
                    
                    <!-- Plano Anual -->
                    <div class="bg-white border-2 border-gray-200 rounded-xl p-6 text-center hover:border-indigo-300 transition duration-200">
                        <div class="mb-4">
                            <i class="fas fa-calendar-alt text-3xl text-indigo-600 mb-2"></i>
                            <h4 class="text-lg font-bold text-gray-900">Anual</h4>
                        </div>
                        <div class="mb-4">
                            <p class="text-3xl font-bold text-indigo-600">R$ 480</p>
                            <p class="text-sm text-gray-600">por ano</p>
                            <p class="text-xs text-green-600 font-semibold">Economia de R$ 120</p>
                        </div>
                        <ul class="text-sm text-gray-600 mb-6 space-y-2">
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Acesso completo</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Suporte VIP</li>
                            <li><i class="fas fa-check text-green-500 mr-2"></i>Atualizações gratuitas</li>
                        </ul>
                        <a href="{{ route('credenciais.planos', $credencial->id) }}" class="block w-full py-2 px-4 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition duration-200 font-semibold">
                            Escolher
                        </a>
                    </div>
                </div>
                
                <!-- Informações Adicionais -->
                <div class="mt-8 text-center">
                    <div class="bg-blue-50 rounded-lg p-4">
                        <h4 class="font-semibold text-blue-900 mb-2">💡 Dica</h4>
                        <p class="text-sm text-blue-700">
                            Você pode acessar o sistema normalmente durante os 7 dias grátis. 
                            Quando o período expirar, você será notificado para escolher um plano.
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="text-center text-gray-500 text-sm">
                <p>Precisa de ajuda? Entre em contato conosco: <a href="mailto:suporte@futurodigital.com" class="text-indigo-600 hover:text-indigo-800">suporte@futurodigital.com</a></p>
            </div>
        </div>
    </div>
</body>
</html> 