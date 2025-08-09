<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Teste CSRF</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <h2 class="mt-6 text-center text-2xl font-extrabold text-gray-900">
                Teste de CSRF
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Token CSRF: {{ csrf_token() }}
            </p>
            
            <form action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="credencial" class="block text-sm font-semibold text-indigo-700">Credencial</label>
                    <input id="credencial" name="credencial" type="text" required 
                        class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2">
                </div>
                <div>
                    <label for="usuario" class="block text-sm font-semibold text-indigo-700">Usuário</label>
                    <input id="usuario" name="usuario" type="text" required 
                        class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2">
                </div>
                <div>
                    <label for="password" class="block text-sm font-semibold text-indigo-700">Senha</label>
                    <input id="password" name="password" type="password" required 
                        class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2">
                </div>
                <button type="submit" class="w-full py-2 px-4 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
                    Testar Login
                </button>
            </form>
            
            <div class="mt-4 text-center">
                <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">
                    Voltar para Login
                </a>
            </div>
        </div>
    </div>
</body>
</html> 