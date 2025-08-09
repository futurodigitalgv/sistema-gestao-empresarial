<!DOCTYPE html>
<html lang="pt-BR" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel - Sistema de Gestão</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        .sidebar-animate {
            animation: sidebar-slide-in 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }
        @keyframes sidebar-slide-in {
            0% {
                opacity: 0;
                transform: translateX(-40px);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }
        @media (max-width: 900px) {
            .sidebar-mobile {
                position: fixed;
                left: 0;
                top: 0;
                height: 100vh;
                z-index: 50;
                background: #fff;
                width: 80vw;
                max-width: 320px;
                box-shadow: 2px 0 12px rgba(0,0,0,0.08);
                transform: translateX(-100%);
                transition: transform 0.3s;
            }
            .sidebar-mobile.open {
                transform: translateX(0);
            }
            .sidebar-backdrop {
                position: fixed;
                top: 0; left: 0; right: 0; bottom: 0;
                background: rgba(0,0,0,0.2);
                z-index: 40;
            }
            .sidebar-desktop { display: none !important; }
        }
        @media (max-width: 900px) {
            .main-content-mobile { padding: 12px !important; }
        }
        .module-link {
            transition: all 0.3s ease;
            box-shadow: 2px 2px 8px rgba(66, 153, 225, 0.2);
            background: linear-gradient(145deg, #ffffff, #f0f5ff);
        }
        .module-link:hover {
            transform: translateY(-2px);
            box-shadow: 4px 4px 12px rgba(66, 153, 225, 0.3);
            background: linear-gradient(145deg, #f0f5ff, #e6efff);
        }
        .renovacao-link {
            background: linear-gradient(145deg, #fef2f2, #fee2e2) !important;
            color: #dc2626 !important;
        }
        .renovacao-link:hover {
            background: linear-gradient(145deg, #fee2e2, #fecaca) !important;
            color: #b91c1c !important;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-indigo-100 via-white to-blue-100 min-h-screen h-full">
    <script>console.log("Layout Painel carregado - Teste Inicial!");</script>
    
    <!-- Aviso de Expiração -->
    @if(session('aviso_expiracao'))
        <div id="aviso-expiracao" class="fixed top-0 left-0 right-0 z-50 bg-yellow-500 text-white p-4 text-center shadow-lg">
            <div class="flex items-center justify-center">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                <span class="font-semibold">{{ session('aviso_expiracao') }}</span>
                <button onclick="fecharAvisoExpiracao()" class="ml-4 text-white hover:text-gray-200">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        
        <script>
            function fecharAvisoExpiracao() {
                const aviso = document.getElementById('aviso-expiracao');
                if (aviso) {
                    aviso.style.display = 'none';
                }
            }
        </script>
    @endif
    
    <!-- Botão de menu mobile -->
    <button id="btn-menu-mobile" class="fixed top-4 left-4 z-50 bg-indigo-600 text-white rounded-full p-2 shadow-lg md:hidden" onclick="abrirSidebarMobile()">
        <i class="fas fa-bars"></i>
    </button>
    <div id="sidebar-backdrop" class="sidebar-backdrop hidden" onclick="fecharSidebarMobile()"></div>
    <div class="flex min-h-screen h-full">
        <!-- Sidebar Desktop -->
        <aside class="w-64 bg-white border-r border-indigo-200 shadow-2xl flex flex-col py-8 px-4 transition-all duration-300 sidebar-animate sidebar-desktop md:block hidden">
            <div class="mb-10 text-center">
                @php
                    use Illuminate\Support\Facades\Storage;
                @endphp
                @if(Storage::exists('logo/logo_4.jpg'))
                    <img src="{{ asset('storage/logo/logo_4.jpg') }}" alt="Logo" class="mx-auto mb-2" style="max-width: 120px; max-height: 120px;">
                @else
                    <h1 class="text-2xl font-extrabold text-indigo-700 tracking-wide bg-indigo-100 p-2 rounded-lg">Futuro Digital Sistemas</h1>
                @endif
            </div>
            <nav class="flex-1">
                <ul class="space-y-2">
                    @php
                        $modulesToShow = collect();
                        if (auth()->check() && (auth()->user()->is_admin ?? false)) {
                            $modulesToShow = \App\Models\Module::all();
                        } else {
                            $modulesToShow = auth()->user()->modules ?? collect();
                        }
                    @endphp

                    @foreach($modulesToShow as $module)
                        @if($module->slug === 'usuarios')
                            @if(auth()->user()->modules->contains('slug', 'usuarios') || (auth()->check() && (auth()->user()->is_admin ?? false)))
                                <li>
                                    <a href="{{ route('users.index') }}" class="module-link flex items-center gap-2 px-4 py-3 rounded-lg font-semibold text-blue-700 transition-all duration-300 text-base">
                                        <i class="fas fa-users h-5 w-5"></i>
                                        <span>Usuários</span>
                                    </a>
                                </li>
                            @endif
                            @continue
                        @endif

                        @if($module->slug === 'renovacao')
                            <li>
                                <a href="{{ route('credenciais.renovar', ['id' => auth()->user()->credencial_id]) }}" class="module-link renovacao-link flex items-center gap-2 px-4 py-3 rounded-lg font-semibold transition-all duration-300 text-base">
                                    <i class="fas fa-redo-alt h-5 w-5"></i>
                                    <span>Renovação</span>
                                </a>
                            </li>
                            @continue
                        @endif

                        @if($module->slug === 'empresa.edit')
                            @continue
                        @endif

                        <li>
                            <a href="{{ route(str_ends_with($module->slug, '.index') ? $module->slug : $module->slug . '.index') }}"
                               class="module-link flex items-center gap-2 px-4 py-3 rounded-lg font-semibold text-blue-700 transition-all duration-300 text-base">
                                @if($module->slug === 'vendas' || $module->slug === 'vendas.index')
                                    <i class="fas fa-shopping-cart h-5 w-5"></i>
                                @elseif($module->slug === 'fornecedores' || $module->slug === 'fornecedores.index')
                                    <i class="fas fa-industry h-5 w-5"></i>
                                @elseif($module->slug === 'relatorios' || $module->slug === 'relatorios.index')
                                    <i class="fas fa-chart-line h-5 w-5"></i>
                                @elseif($module->slug === 'produtos' || $module->slug === 'produtos.index')
                                    <i class="fas fa-boxes h-5 w-5"></i>
                                @elseif($module->slug === 'clientes' || $module->slug === 'clientes.index')
                                    <i class="fas fa-user-friends h-5 w-5"></i>
                                @elseif($module->slug === 'ordens' || $module->slug === 'ordens.index')
                                    <i class="fas fa-wrench h-5 w-5"></i>
                                @elseif($module->slug === 'devolucoes' || $module->slug === 'devolucoes.index')
                                    <i class="fas fa-undo-alt h-5 w-5"></i>
                                @else
                                    <i class="fas fa-cog h-5 w-5"></i>
                                @endif
                                <span>{{ $module->nome }}</span>
                            </a>
                        </li>
                    @endforeach
                    {{-- Exibe "Editar Dados" só se o usuário tiver permissão --}}
                    @if(auth()->check() && ((auth()->user()->is_admin ?? false) || auth()->user()->modules->contains('slug', 'empresa.edit')))
                        <li>
                            @if(Route::has('empresa.edit'))
                                <a href="{{ route('empresa.edit') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg font-semibold text-blue-700 hover:bg-blue-100 transition-all duration-200 {{ request()->routeIs('empresa.edit') ? 'bg-blue-200' : '' }} text-base">
                                    <i class="fas fa-building h-5 w-5"></i>
                                    Editar Dados
                                </a>
                            @else
                                <span class="flex items-center gap-2 px-3 py-2 rounded-lg font-semibold text-gray-400 text-base">
                                    <i class="fas fa-building h-5 w-5"></i>
                                    Editar Dados
                                </span>
                            @endif
                        </li>
                    @endif
                </ul>
            </nav>
            <div class="mt-10 text-center">
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="inline-block px-6 py-2 bg-red-500 text-white rounded-md font-semibold hover:bg-red-600 transition">Sair</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
            </div>
        </aside>
        <!-- Sidebar Mobile -->
        <aside id="sidebar-mobile" class="sidebar-mobile sidebar-animate flex flex-col py-8 px-4 md:hidden">
            <div class="mb-10 text-center">
                <h1 class="text-2xl font-extrabold text-indigo-700 tracking-wide bg-indigo-100 p-2 rounded-lg">Futuro Digital Sistemas</h1>
                <button onclick="fecharSidebarMobile()" class="absolute top-4 right-4 text-gray-500 text-2xl">&times;</button>
            </div>
            <nav class="flex-1">
                <ul class="space-y-2">
                    @php
                        $modulesToShow = collect();
                        if (auth()->check() && (auth()->user()->is_admin ?? false)) {
                            $modulesToShow = \App\Models\Module::all();
                        } else {
                            $modulesToShow = auth()->user()->modules ?? collect();
                        }
                    @endphp
                    @foreach($modulesToShow as $module)
                        @if($module->slug === 'usuarios')
                            @if(auth()->user()->modules->contains('slug', 'usuarios') || (auth()->check() && (auth()->user()->is_admin ?? false)))
                                <li>
                                    <a href="{{ route('users.index') }}" class="module-link flex items-center gap-2 px-4 py-3 rounded-lg font-semibold text-blue-700 transition-all duration-300 text-base">
                                        <i class="fas fa-users h-5 w-5"></i>
                                        <span>Usuários</span>
                                    </a>
                                </li>
                            @endif
                            @continue
                        @endif

                        @if($module->slug === 'renovacao')
                            <li>
                                <a href="{{ route('credenciais.renovar', ['id' => auth()->user()->credencial_id]) }}" class="module-link renovacao-link flex items-center gap-2 px-4 py-3 rounded-lg font-semibold transition-all duration-300 text-base">
                                    <i class="fas fa-redo-alt h-5 w-5"></i>
                                    <span>Renovação</span>
                                </a>
                            </li>
                            @continue
                        @endif

                        @if($module->slug === 'empresa.edit')
                            @continue
                        @endif

                        <li>
                            <a href="{{ route(str_ends_with($module->slug, '.index') ? $module->slug : $module->slug . '.index') }}" class="module-link flex items-center gap-2 px-4 py-3 rounded-lg font-semibold text-blue-700 transition-all duration-300 text-base">
                                @if($module->slug === 'vendas' || $module->slug === 'vendas.index')
                                    <i class="fas fa-shopping-cart h-5 w-5"></i>
                                @elseif($module->slug === 'fornecedores' || $module->slug === 'fornecedores.index')
                                    <i class="fas fa-industry h-5 w-5"></i>
                                @elseif($module->slug === 'relatorios' || $module->slug === 'relatorios.index')
                                    <i class="fas fa-chart-line h-5 w-5"></i>
                                @elseif($module->slug === 'produtos' || $module->slug === 'produtos.index')
                                    <i class="fas fa-boxes h-5 w-5"></i>
                                @elseif($module->slug === 'clientes' || $module->slug === 'clientes.index')
                                    <i class="fas fa-user-friends h-5 w-5"></i>
                                @elseif($module->slug === 'ordens' || $module->slug === 'ordens.index')
                                    <i class="fas fa-wrench h-5 w-5"></i>
                                @elseif($module->slug === 'devolucoes' || $module->slug === 'devolucoes.index')
                                    <i class="fas fa-undo-alt h-5 w-5"></i>
                                @else
                                    <i class="fas fa-cog h-5 w-5"></i>
                                @endif
                                <span>{{ $module->nome }}</span>
                            </a>
                        </li>
                    @endforeach
                    {{-- Exibe "Editar Dados" só se o usuário tiver permissão --}}
                    @if(auth()->check() && ((auth()->user()->is_admin ?? false) || auth()->user()->modules->contains('slug', 'empresa.edit')))
                        <li>
                            @if(Route::has('empresa.edit'))
                                <a href="{{ route('empresa.edit') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg font-semibold text-blue-700 hover:bg-blue-100 transition-all duration-200 {{ request()->routeIs('empresa.edit') ? 'bg-blue-200' : '' }} text-base">
                                    <i class="fas fa-building h-5 w-5"></i>
                                    Editar Dados
                                </a>
                            @else
                                <span class="flex items-center gap-2 px-3 py-2 rounded-lg font-semibold text-gray-400 text-base">
                                    <i class="fas fa-building h-5 w-5"></i>
                                    Editar Dados
                                </span>
                            @endif
                        </li>
                    @endif
                </ul>
            </nav>
            <div class="mt-10 text-center">
                <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="inline-block px-6 py-2 bg-red-500 text-white rounded-md font-semibold hover:bg-red-600 transition">Sair</a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
            </div>
        </aside>

        <!-- Main content -->
        <main class="flex-1 p-8 main-content-mobile">
            @yield('content')
            <script>console.log("Layout Painel: fim do arquivo");</script>
        </main>
    </div>
    <script>
        function abrirSidebarMobile() {
            document.getElementById('sidebar-mobile').classList.add('open');
            document.getElementById('sidebar-backdrop').classList.remove('hidden');
        }

        function fecharSidebarMobile() {
            document.getElementById('sidebar-mobile').classList.remove('open');
            document.getElementById('sidebar-backdrop').classList.add('hidden');
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    
    <script>
        // Remove automaticamente todas as mensagens de sucesso após 3 segundos
        document.addEventListener('DOMContentLoaded', function() {
            // Para mensagens de sessão
            const successAlerts = document.querySelectorAll('.alert-success, .bg-green-100');
            successAlerts.forEach(function(alert) {
                setTimeout(function() {
                    if (alert && alert.parentNode) {
                        alert.remove();
                    }
                }, 3000);
            });
            
            // Para mensagens dinâmicas criadas via JavaScript
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    mutation.addedNodes.forEach(function(node) {
                        if (node.nodeType === 1 && (node.classList.contains('alert-success') || node.classList.contains('bg-green-100'))) {
                            setTimeout(function() {
                                if (node && node.parentNode) {
                                    node.remove();
                                }
                            }, 3000);
                        }
                    });
                });
            });
            
            observer.observe(document.body, {
                childList: true,
                subtree: true
            });
        });
    </script>
    
    @yield('scripts')
</body>
</html>