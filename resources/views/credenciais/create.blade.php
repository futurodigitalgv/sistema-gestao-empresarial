<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Empresa - Sistema de Gestão</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-indigo-100 via-white to-blue-100 min-h-screen">
    <div class="min-h-screen flex flex-col items-center justify-center">
        <div class="mb-8 mt-4">
            <h1 class="text-4xl font-extrabold text-indigo-700 drop-shadow-md tracking-wide">Sistema de Gestão</h1>
        </div>
        <div class="w-full max-w-lg p-10 bg-white rounded-2xl shadow-2xl border border-indigo-200">
            <div class="mb-8">
                <h2 class="text-center text-3xl font-extrabold text-indigo-800 mb-2">Cadastro de Empresa</h2>
                <p class="text-center text-base text-gray-600">Crie sua empresa e tenha um sistema exclusivo para sua gestão!</p>
            </div>
            
            @if($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    <h3 class="font-bold mb-2">Erros encontrados:</h3>
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif
            
            <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                <h3 class="text-sm font-semibold text-blue-800 mb-2">📋 Campos Obrigatórios:</h3>
                <p class="text-xs text-blue-700">Apenas os campos marcados com * são obrigatórios. Os demais campos podem ser preenchidos posteriormente.</p>
            </div>
            
            <form class="space-y-4" action="{{ route('credenciais.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <!-- CAMPOS OBRIGATÓRIOS -->
                <div class="mb-6">
                    <h3 class="text-lg font-semibold text-indigo-800 mb-4 border-b border-indigo-200 pb-2">Campos Obrigatórios</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label for="razao_social" class="block text-sm font-semibold text-indigo-700">Razão Social *</label>
                            <input id="razao_social" name="razao_social" type="text" required class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('razao_social') }}">
                            @error('razao_social')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        
                        <div>
                            <label for="credencial" class="block text-sm font-semibold text-indigo-700">Credencial de acesso *</label>
                            <input id="credencial" name="credencial" type="text" required pattern="[a-zA-Z0-9_]+" class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('credencial') }}" placeholder="ex: futurodigital, loja1, empresaabc">
                            <span class="text-xs text-gray-500">Nome curto, sem espaços, usado no login. Ex: futurodigital</span>
                            @error('credencial')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        
                        <div>
                            <label for="nome_fantasia" class="block text-sm font-semibold text-indigo-700">Nome Fantasia *</label>
                            <input id="nome_fantasia" name="nome_fantasia" type="text" required class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('nome_fantasia') }}">
                            @error('nome_fantasia')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        
                        <div>
                            <label for="nome_responsavel" class="block text-sm font-semibold text-indigo-700">Nome do Responsável *</label>
                            <input id="nome_responsavel" name="nome_responsavel" type="text" required class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('nome_responsavel') }}">
                            @error('nome_responsavel')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        
                        <div>
                            <label for="nome_usuario" class="block text-sm font-semibold text-indigo-700">Nome de Usuário *</label>
                            <input id="nome_usuario" name="nome_usuario" type="text" required class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('nome_usuario') }}">
                            @error('nome_usuario')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        
                        <div>
                            <label for="password" class="block text-sm font-semibold text-indigo-700">Senha *</label>
                            <input id="password" name="password" type="password" required class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150">
                            @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        
                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-indigo-700">Confirme a Senha *</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150">
                        </div>
                    </div>
                </div>
                
                <!-- CAMPOS OPCIONAIS -->
                <div class="mt-8">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4 border-b border-gray-200 pb-2">Campos Opcionais</h3>
                    <p class="text-xs text-gray-600 mb-4">Estes campos podem ser preenchidos posteriormente no painel administrativo.</p>
                    
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label for="cnpj" class="block text-sm font-semibold text-gray-700">CNPJ</label>
                                <input id="cnpj" name="cnpj" type="text" class="mt-1 block w-full rounded-lg border-2 border-gray-300 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('cnpj') }}">
                                @error('cnpj')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="cpf" class="block text-sm font-semibold text-gray-700">CPF</label>
                                <input id="cpf" name="cpf" type="text" class="mt-1 block w-full rounded-lg border-2 border-gray-300 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('cpf') }}">
                                @error('cpf')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label for="telefone" class="block text-sm font-semibold text-gray-700">Telefone</label>
                                <input id="telefone" name="telefone" type="text" class="mt-1 block w-full rounded-lg border-2 border-gray-300 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('telefone') }}">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-700">E-mail</label>
                                <input id="email" name="email" type="email" class="mt-1 block w-full rounded-lg border-2 border-gray-300 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('email') }}">
                                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label for="inscricao_estadual" class="block text-sm font-semibold text-gray-700">Inscrição Estadual</label>
                                <input id="inscricao_estadual" name="inscricao_estadual" type="text" class="mt-1 block w-full rounded-lg border-2 border-gray-300 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('inscricao_estadual') }}">
                            </div>
                            <div>
                                <label for="inscricao_municipal" class="block text-sm font-semibold text-gray-700">Inscrição Municipal</label>
                                <input id="inscricao_municipal" name="inscricao_municipal" type="text" class="mt-1 block w-full rounded-lg border-2 border-gray-300 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('inscricao_municipal') }}">
                            </div>
                        </div>
                        
                        <div>
                            <label for="regime_tributario" class="block text-sm font-semibold text-gray-700">Regime Tributário</label>
                            <select id="regime_tributario" name="regime_tributario" class="mt-1 block w-full rounded-lg border-2 border-gray-300 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150">
                                <option value="">Selecione</option>
                                <option value="MEI" {{ old('regime_tributario') == 'MEI' ? 'selected' : '' }}>MEI</option>
                                <option value="Simples Nacional" {{ old('regime_tributario') == 'Simples Nacional' ? 'selected' : '' }}>Simples Nacional</option>
                                <option value="Lucro Presumido" {{ old('regime_tributario') == 'Lucro Presumido' ? 'selected' : '' }}>Lucro Presumido</option>
                                <option value="Lucro Real" {{ old('regime_tributario') == 'Lucro Real' ? 'selected' : '' }}>Lucro Real</option>
                            </select>
                        </div>
                        
                        <div>
                            <label for="cnae" class="block text-sm font-semibold text-gray-700">CNAE Principal</label>
                            <input id="cnae" name="cnae" type="text" class="mt-1 block w-full rounded-lg border-2 border-gray-300 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('cnae') }}">
                        </div>
                        
                        <div>
                            <label for="data_inicio_atividade" class="block text-sm font-semibold text-gray-700">Data de Início de Atividade</label>
                            <input id="data_inicio_atividade" name="data_inicio_atividade" type="date" class="mt-1 block w-full rounded-lg border-2 border-gray-300 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('data_inicio_atividade') }}">
                        </div>
                        
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label for="responsavel_legal" class="block text-sm font-semibold text-gray-700">Responsável Legal</label>
                                <input id="responsavel_legal" name="responsavel_legal" type="text" class="mt-1 block w-full rounded-lg border-2 border-gray-300 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('responsavel_legal') }}">
                            </div>
                            <div>
                                <label for="cpf_responsavel" class="block text-sm font-semibold text-gray-700">CPF do Responsável</label>
                                <input id="cpf_responsavel" name="cpf_responsavel" type="text" class="mt-1 block w-full rounded-lg border-2 border-gray-300 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('cpf_responsavel') }}">
                            </div>
                        </div>
                        
                        <div>
                            <label for="logradouro" class="block text-sm font-semibold text-gray-700">Logradouro</label>
                            <input id="logradouro" name="logradouro" type="text" class="mt-1 block w-full rounded-lg border-2 border-gray-300 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('logradouro') }}">
                        </div>
                        
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label for="numero" class="block text-sm font-semibold text-gray-700">Número</label>
                                <input id="numero" name="numero" type="text" class="mt-1 block w-full rounded-lg border-2 border-gray-300 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('numero') }}">
                            </div>
                            <div>
                                <label for="complemento" class="block text-sm font-semibold text-gray-700">Complemento</label>
                                <input id="complemento" name="complemento" type="text" class="mt-1 block w-full rounded-lg border-2 border-gray-300 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('complemento') }}">
                            </div>
                        </div>
                        
                        <div>
                            <label for="bairro" class="block text-sm font-semibold text-gray-700">Bairro</label>
                            <input id="bairro" name="bairro" type="text" class="mt-1 block w-full rounded-lg border-2 border-gray-300 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('bairro') }}">
                        </div>
                        
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label for="municipio" class="block text-sm font-semibold text-gray-700">Município</label>
                                <input id="municipio" name="municipio" type="text" class="mt-1 block w-full rounded-lg border-2 border-gray-300 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('municipio') }}">
                            </div>
                            <div>
                                <label for="codigo_ibge" class="block text-sm font-semibold text-gray-700">Código IBGE</label>
                                <input id="codigo_ibge" name="codigo_ibge" type="text" class="mt-1 block w-full rounded-lg border-2 border-gray-300 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('codigo_ibge') }}">
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label for="uf" class="block text-sm font-semibold text-gray-700">UF</label>
                                <input id="uf" name="uf" type="text" maxlength="2" class="mt-1 block w-full rounded-lg border-2 border-gray-300 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('uf') }}">
                            </div>
                            <div>
                                <label for="cep" class="block text-sm font-semibold text-gray-700">CEP</label>
                                <input id="cep" name="cep" type="text" class="mt-1 block w-full rounded-lg border-2 border-gray-300 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('cep') }}">
                            </div>
                        </div>
                        
                        <div>
                            <label for="pais" class="block text-sm font-semibold text-gray-700">País</label>
                            <input id="pais" name="pais" type="text" class="mt-1 block w-full rounded-lg border-2 border-gray-300 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150" value="{{ old('pais', 'Brasil') }}">
                        </div>
                        
                        <div>
                            <label for="logo" class="block text-sm font-semibold text-gray-700">Logo da Empresa (opcional)</label>
                            <input id="logo" name="logo" type="file" accept="image/*" class="mt-1 block w-full text-sm text-gray-700">
                        </div>
                        
                        <div>
                            <label for="certificado_digital" class="block text-sm font-semibold text-gray-700">Certificado Digital (A1 - .pfx, opcional)</label>
                            <input id="certificado_digital" name="certificado_digital" type="file" accept=".pfx,.p12" class="mt-1 block w-full text-sm text-gray-700">
                        </div>
                        
                        <div>
                            <label for="senha_certificado" class="block text-sm font-semibold text-gray-700">Senha do Certificado Digital</label>
                            <input id="senha_certificado" name="senha_certificado" type="password" class="mt-1 block w-full rounded-lg border-2 border-gray-300 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150">
                        </div>
                    </div>
                </div>
                
                <div>
                    <button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-base font-bold rounded-md text-white bg-gradient-to-r from-indigo-500 to-blue-500 hover:from-indigo-600 hover:to-blue-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 mt-6 shadow-lg transition-all duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                        Cadastrar Empresa
                    </button>
                </div>
            </form>
        </div>
    </div>
    <style>
        .input-form {
            @apply mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2 transition-all duration-150;
        }
        .input-form-file {
            @apply mt-1 block w-full text-sm text-gray-700;
        }
    </style>
</body>
</html> 