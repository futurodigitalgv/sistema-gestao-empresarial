<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Sistema de Gestão</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 0;
            border-radius: 12px;
            width: 90%;
            max-width: 800px;
            max-height: 80vh;
            overflow-y: auto;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
        .tab-button {
            background-color: #f3f4f6;
            border: none;
            padding: 12px 20px;
            cursor: pointer;
            transition: all 0.3s;
        }
        .tab-button.active {
            background-color: #3b82f6;
            color: white;
        }
        .tab-button:hover {
            background-color: #dbeafe;
        }
        .tab-button.active:hover {
            background-color: #2563eb;
        }
        .video-card {
            transition: transform 0.2s;
        }
        .video-card:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                    Sistema de Gestão
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Faça login para acessar o sistema
                </p>
            </div>
            @if ($errors->any())
                <div class="mb-4">
                    <div class="text-red-600 bg-red-100 border border-red-300 rounded-lg px-4 py-3">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                </div>
            @endif
            <form class="mt-8 space-y-6" action="{{ route('login') }}" method="POST" id="loginForm">
                @csrf
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label for="credencial" class="block text-sm font-semibold text-indigo-700">Credencial *</label>
                        <input id="credencial" name="credencial" type="text" required 
                            class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150 @error('credencial') border-red-500 @enderror"
                            placeholder="Credencial" value="{{ old('credencial') }}">
                        @error('credencial')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="usuario" class="block text-sm font-semibold text-indigo-700">Usuário *</label>
                        <input id="usuario" name="usuario" type="text" required 
                            class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150 @error('usuario') border-red-500 @enderror"
                            placeholder="Usuário" value="{{ old('usuario') }}">
                        @error('usuario')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-semibold text-indigo-700">Senha *</label>
                        <input id="password" name="password" type="password" required 
                            class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150 @error('password') border-red-500 @enderror"
                            placeholder="Senha">
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <button type="submit" 
                        class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Entrar
                    </button>
                </div>
                
                <!-- Botão Vídeos Tutoriais -->
                <div class="text-center">
                    <button type="button" onclick="openTutorialModal()" 
                        class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-blue-600 bg-blue-50 border border-blue-200 rounded-md hover:bg-blue-100 transition-colors">
                        <i class="fas fa-play-circle"></i>
                        Vídeos Tutoriais
                    </button>
                </div>
                
                <div class="mt-4 text-center">
                    <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:underline flex items-center justify-center gap-2">
                        <svg xmlns='http://www.w3.org/2000/svg' class='h-5 w-5 inline' fill='none' viewBox='0 0 24 24' stroke='currentColor'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M12 11c0-1.104.896-2 2-2s2 .896 2 2-.896 2-2 2-2-.896-2-2zm0 0V7m0 4v4m0 0h4m-4 0H8'/></svg>
                        Esqueci minha senha
                    </a>
                </div>
            </form>
            <!-- Informações de Suporte -->
            <div class="mt-6 text-center">
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <h3 class="text-lg font-bold text-green-700 mb-2">
                        <i class="fas fa-headset mr-2"></i>Suporte Técnico
                    </h3>
                    <div class="space-y-2">
                        <div class="flex items-center justify-center gap-2 text-green-700">
                            <i class="fas fa-phone"></i>
                            <a href="tel:33988322820" class="hover:underline font-semibold">(33) 98832-2820</a>
                        </div>
                        <div class="flex items-center justify-center gap-2 text-green-700">
                            <i class="fas fa-envelope"></i>
                            <a href="mailto:futurodigitalgv@gmail.com" class="hover:underline font-semibold">futurodigitalgv@gmail.com</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 text-center">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h3 class="text-lg font-bold text-blue-700 mb-2">Cadastre-se aqui!</h3>
                    <p class="text-blue-700 mb-4">Venha para o melhor sistema de gestão de empresa.<br>Cada empresa tem seu ambiente exclusivo, com seus próprios usuários, produtos e vendas.</p>
                    <a href="{{ route('credenciais.create') }}" class="inline-block px-6 py-2 bg-blue-600 text-white rounded-md font-semibold hover:bg-blue-700 transition">Cadastrar minha empresa</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Vídeos Tutoriais -->
    <div id="tutorialModal" class="modal">
        <div class="modal-content">
            <div class="bg-blue-600 text-white p-4 rounded-t-lg flex justify-between items-center">
                <h2 class="text-xl font-bold">
                    <i class="fas fa-play-circle mr-2"></i>
                    Vídeos Tutoriais
                </h2>
                <button onclick="closeTutorialModal()" class="text-white hover:text-gray-200 text-2xl">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <!-- Abas -->
            <div class="flex border-b overflow-x-auto">
                <button class="tab-button active" onclick="openTab('cadastro')">
                    <i class="fas fa-user-plus mr-2"></i>Cadastro
                </button>
                <button class="tab-button" onclick="openTab('usuarios')">
                    <i class="fas fa-users-cog mr-2"></i>Usuários
                </button>
                <button class="tab-button" onclick="openTab('fornecedores')">
                    <i class="fas fa-truck mr-2"></i>Fornecedores
                </button>
                <button class="tab-button" onclick="openTab('produtos')">
                    <i class="fas fa-boxes mr-2"></i>Produtos
                </button>
                <button class="tab-button" onclick="openTab('clientes')">
                    <i class="fas fa-users mr-2"></i>Clientes
                </button>
                <button class="tab-button" onclick="openTab('vendas_sem_nfe')">
                    <i class="fas fa-shopping-cart mr-2"></i>Vendas sem NFe
                </button>
                <button class="tab-button" onclick="openTab('vendas_com_nfe')">
                    <i class="fas fa-file-invoice-dollar mr-2"></i>Vendas com NFe
                </button>
                <button class="tab-button" onclick="openTab('ordem_servico')">
                    <i class="fas fa-tools mr-2"></i>Ordem de Serviço
                </button>
                <button class="tab-button" onclick="openTab('relatorios')">
                    <i class="fas fa-chart-bar mr-2"></i>Relatórios
                </button>
            </div>
            
            <!-- Conteúdo das Abas -->
            <div class="p-6">
                <!-- Aba Cadastro -->
                <div id="cadastro" class="tab-content active">
                    <h3 class="text-lg font-bold mb-4 text-gray-800">Cadastro de Credencial</h3>
                    <div class="grid grid-cols-1 gap-4">
                        <div class="video-card bg-gray-50 rounded-lg p-4 border">
                            <div class="aspect-w-16 aspect-h-9 mb-3">
                                <iframe class="w-full h-48 rounded" src="https://www.youtube.com/embed/l28OVN5xl34" frameborder="0" allowfullscreen></iframe>
                            </div>
                            <h4 class="font-semibold text-gray-800">Como cadastrar uma credencial</h4>
                            <p class="text-sm text-gray-600 mt-1">Aprenda a criar sua empresa no sistema</p>
                        </div>
                    </div>
                </div>
                
                <!-- Aba Usuários -->
                <div id="usuarios" class="tab-content">
                    <h3 class="text-lg font-bold mb-4 text-gray-800">Cadastro de Usuários</h3>
                    <div class="grid grid-cols-1 gap-4">
                        <div class="video-card bg-gray-50 rounded-lg p-4 border">
                            <div class="aspect-w-16 aspect-h-9 mb-3">
                                <iframe class="w-full h-48 rounded" src="https://www.youtube.com/embed/q1_UQInI4nA" frameborder="0" allowfullscreen></iframe>
                            </div>
                            <h4 class="font-semibold text-gray-800">Cadastrando usuários</h4>
                            <p class="text-sm text-gray-600 mt-1">Como adicionar usuários ao sistema</p>
                        </div>
                    </div>
                </div>
                
                <!-- Aba Fornecedores -->
                <div id="fornecedores" class="tab-content">
                    <h3 class="text-lg font-bold mb-4 text-gray-800">Cadastro de Fornecedores</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="video-card bg-gray-50 rounded-lg p-4 border">
                            <div class="aspect-w-16 aspect-h-9 mb-3">
                                <iframe class="w-full h-48 rounded" src="https://www.youtube.com/embed/e0GN3zDol30" frameborder="0" allowfullscreen></iframe>
                            </div>
                            <h4 class="font-semibold text-gray-800">Cadastrando fornecedores</h4>
                            <p class="text-sm text-gray-600 mt-1">Como adicionar fornecedores ao sistema</p>
                        </div>
                    </div>
                </div>
                
                <!-- Aba Produtos -->
                <div id="produtos" class="tab-content">
                    <h3 class="text-lg font-bold mb-4 text-gray-800">Cadastro de Produtos</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="video-card bg-gray-50 rounded-lg p-4 border">
                            <div class="aspect-w-16 aspect-h-9 mb-3">
                                <iframe class="w-full h-48 rounded" src="https://www.youtube.com/embed/KvLANoXTXjk" frameborder="0" allowfullscreen></iframe>
                            </div>
                            <h4 class="font-semibold text-gray-800">Cadastro de produtos</h4>
                            <p class="text-sm text-gray-600 mt-1">Como adicionar produtos ao sistema</p>
                        </div>
                    </div>
                </div>
                
                <!-- Aba Clientes -->
                <div id="clientes" class="tab-content">
                    <h3 class="text-lg font-bold mb-4 text-gray-800">Cadastro de Clientes</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="video-card bg-gray-50 rounded-lg p-4 border">
                            <div class="aspect-w-16 aspect-h-9 mb-3">
                                <iframe class="w-full h-48 rounded" src="https://www.youtube.com/embed/oLjMNzIXWTw" frameborder="0" allowfullscreen></iframe>
                            </div>
                            <h4 class="font-semibold text-gray-800">Cadastro de clientes</h4>
                            <p class="text-sm text-gray-600 mt-1">Como cadastrar e gerenciar clientes</p>
                        </div>
                    </div>
                </div>
                
                <!-- Aba Vendas sem NFe -->
                <div id="vendas_sem_nfe" class="tab-content">
                    <h3 class="text-lg font-bold mb-4 text-gray-800">Vendas sem NFe</h3>
                    <div class="grid grid-cols-1 gap-4">
                        <div class="video-card bg-gray-50 rounded-lg p-4 border">
                            <div class="aspect-w-16 aspect-h-9 mb-3">
                                <iframe class="w-full h-48 rounded" src="https://www.youtube.com/embed/jlBlAI3b3Vk" frameborder="0" allowfullscreen></iframe>
                            </div>
                            <h4 class="font-semibold text-gray-800">Realizando uma venda simples</h4>
                            <p class="text-sm text-gray-600 mt-1">Passo a passo para vendas sem NFe</p>
                        </div>
                    </div>
                </div>
                
                <!-- Aba Vendas com NFe -->
                <div id="vendas_com_nfe" class="tab-content">
                    <h3 class="text-lg font-bold mb-4 text-gray-800">Vendas com NFe</h3>
                    <div class="grid grid-cols-1 gap-4">
                        <div class="video-card bg-gray-50 rounded-lg p-4 border">
                            <div class="aspect-w-16 aspect-h-9 mb-3">
                                <iframe class="w-full h-48 rounded" src="https://www.youtube.com/embed/txilOGqe-5o" frameborder="0" allowfullscreen></iframe>
                            </div>
                            <h4 class="font-semibold text-gray-800">Realizando venda com NFe</h4>
                            <p class="text-sm text-gray-600 mt-1">Passo a passo para vendas com NFe</p>
                        </div>
                    </div>
                </div>
                
                <!-- Aba Ordem de Serviço -->
                <div id="ordem_servico" class="tab-content">
                    <h3 class="text-lg font-bold mb-4 text-gray-800">Ordem de Serviço</h3>
                    <div class="grid grid-cols-1 gap-4">
                        <div class="video-card bg-gray-50 rounded-lg p-4 border">
                            <div class="aspect-w-16 aspect-h-9 mb-3">
                                <iframe class="w-full h-48 rounded" src="https://www.youtube.com/embed/8CegO3qwhwI" frameborder="0" allowfullscreen></iframe>
                            </div>
                            <h4 class="font-semibold text-gray-800">Criando ordem de serviço</h4>
                            <p class="text-sm text-gray-600 mt-1">Como criar e gerenciar ordens de serviço</p>
                        </div>
                    </div>
                </div>
                
                <!-- Aba Relatórios -->
                <div id="relatorios" class="tab-content">
                    <h3 class="text-lg font-bold mb-4 text-gray-800">Relatórios</h3>
                    <div class="grid grid-cols-1 gap-4">
                        <div class="video-card bg-gray-50 rounded-lg p-4 border">
                            <div class="aspect-w-16 aspect-h-9 mb-3">
                                <iframe class="w-full h-48 rounded" src="https://www.youtube.com/embed/1lm8gQ7KJ8w" frameborder="0" allowfullscreen></iframe>
                            </div>
                            <h4 class="font-semibold text-gray-800">Relatório de vendas</h4>
                            <p class="text-sm text-gray-600 mt-1">Como gerar e analisar relatórios de vendas</p>
                        </div>
                    </div>
                </div>
                

            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('loginForm');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        console.log('=== Login Form Debug ===');
        console.log('CSRF Token:', csrfToken);
        console.log('Form action:', form.action);
        console.log('Form method:', form.method);
        
        form.addEventListener('submit', function(e) {
            console.log('=== Form Submit ===');
            console.log('Form data:', new FormData(form));
            console.log('CSRF Token in form:', document.querySelector('input[name="_token"]').value);
            console.log('CSRF Token in meta:', csrfToken);
            
            // Log dos dados do formulário
            const formData = new FormData(form);
            for (let [key, value] of formData.entries()) {
                console.log(key + ':', value);
            }
        });
    });

    // Funções do Modal
    function openTutorialModal() {
        document.getElementById('tutorialModal').style.display = 'block';
    }

    function closeTutorialModal() {
        document.getElementById('tutorialModal').style.display = 'none';
    }

    function openTab(tabName) {
        // Esconder todos os conteúdos das abas
        const tabContents = document.getElementsByClassName('tab-content');
        for (let content of tabContents) {
            content.classList.remove('active');
        }
        
        // Remover classe active de todos os botões
        const tabButtons = document.getElementsByClassName('tab-button');
        for (let button of tabButtons) {
            button.classList.remove('active');
        }
        
        // Mostrar o conteúdo da aba selecionada
        document.getElementById(tabName).classList.add('active');
        
        // Adicionar classe active ao botão clicado
        event.target.classList.add('active');
    }

    // Fechar modal ao clicar fora dele
    window.onclick = function(event) {
        const modal = document.getElementById('tutorialModal');
        if (event.target == modal) {
            closeTutorialModal();
        }
    }
    </script>
</body>
</html>
