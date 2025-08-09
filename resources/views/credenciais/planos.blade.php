<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escolha seu Plano</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="max-w-2xl w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">Escolha seu Plano</h2>
            <p class="mb-6 text-gray-700">Selecione o plano ideal para sua empresa <b>{{ $credencial->nome }}</b>:</p>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="p-6 bg-white border rounded-lg shadow text-center">
                    <h3 class="text-lg font-bold mb-2">Teste</h3>
                    <p class="text-2xl font-bold text-green-600 mb-2">R$ 0,50</p>
                    <p class="mb-4">Acesso por 1 dia</p>
                    <form action="{{ route('credenciais.escolherPlano', $credencial->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="plano" value="teste">
                        <button type="submit" class="w-full py-2 px-4 bg-green-600 text-white rounded hover:bg-green-700 transition">Escolher Teste</button>
                    </form>
                </div>
                <div class="p-6 bg-white border rounded-lg shadow text-center">
                    <h3 class="text-lg font-bold mb-2">Mensal</h3>
                    <p class="text-2xl font-bold text-indigo-600 mb-2">R$ 50</p>
                    <p class="mb-4">Acesso por 30 dias</p>
                    <form action="{{ route('credenciais.escolherPlano', $credencial->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="plano" value="mensal">
                        <button type="submit" class="w-full py-2 px-4 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Escolher Mensal</button>
                    </form>
                </div>
                <div class="p-6 bg-white border rounded-lg shadow text-center">
                    <h3 class="text-lg font-bold mb-2">Semestral</h3>
                    <p class="text-2xl font-bold text-indigo-600 mb-2">R$ 270</p>
                    <p class="mb-4">Acesso por 6 meses</p>
                    <form action="{{ route('credenciais.escolherPlano', $credencial->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="plano" value="semestral">
                        <button type="submit" class="w-full py-2 px-4 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Escolher Semestral</button>
                    </form>
                </div>
                <div class="p-6 bg-white border rounded-lg shadow text-center">
                    <h3 class="text-lg font-bold mb-2">Anual</h3>
                    <p class="text-2xl font-bold text-indigo-600 mb-2">R$ 480</p>
                    <p class="mb-4">Acesso por 12 meses</p>
                    <form action="{{ route('credenciais.escolherPlano', $credencial->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="plano" value="anual">
                        <button type="submit" class="w-full py-2 px-4 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Escolher Anual</button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</body>
</html> 