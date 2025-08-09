@extends('layouts.painel')

@section('content')
    <div class="w-full mx-auto bg-white p-6 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Fornecedores Cadastrados</h1>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Sucesso!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <div class="mb-4">
            <a href="{{ route('fornecedores.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-2 rounded focus:outline-none focus:shadow-outline text-xs">
                Cadastrar Novo Fornecedor
            </a>
        </div>

        @if($fornecedores->isEmpty())
            <p class="text-gray-600 text-xs">Nenhum fornecedor cadastrado ainda.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white">
                    <thead>
                        <tr>
                            <th class="py-1 px-2 border-b border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nome Fantasia</th>
                            <th class="py-1 px-2 border-b border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">CNPJ</th>
                            <th class="py-1 px-2 border-b border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Telefone</th>
                            <th class="py-1 px-2 border-b border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">E-mail</th>
                            <th class="py-1 px-2 border-b border-gray-200 bg-gray-50 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($fornecedores as $fornecedor)
                            <tr>
                                <td class="py-1 px-2 border-b border-gray-200 text-xs">{{ $fornecedor->nome_fantasia }}</td>
                                <td class="py-1 px-2 border-b border-gray-200 text-xs">{{ $fornecedor->cnpj }}</td>
                                <td class="py-1 px-2 border-b border-gray-200 text-xs">{{ $fornecedor->telefone }}</td>
                                <td class="py-1 px-2 border-b border-gray-200 text-xs">{{ $fornecedor->email }}</td>
                                <td class="py-1 px-2 border-b border-gray-200 text-right flex gap-1 justify-center">
                                    <a href="{{ route('fornecedores.edit', $fornecedor->id) }}" class="text-blue-600 hover:text-blue-900 px-2 py-1 text-xs">Editar</a>
                                    <form action="{{ route('fornecedores.destroy', $fornecedor->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este fornecedor?');" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900 ml-1 px-2 py-1 text-xs bg-transparent border-none">Excluir</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection 