@extends('layouts.painel')

@section('content')
    <div class="w-full max-w-4xl mx-auto bg-white p-8 rounded-lg shadow-md">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Editar Fornecedor</h1>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Sucesso!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('fornecedores.update', $fornecedor->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="mb-4">
                    <label for="nome_fantasia" class="block text-gray-700 text-sm font-bold mb-2">Nome Fantasia:</label>
                    <input type="text" name="nome_fantasia" id="nome_fantasia" value="{{ old('nome_fantasia', $fornecedor->nome_fantasia) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="razao_social" class="block text-gray-700 text-sm font-bold mb-2">Razão Social:</label>
                    <input type="text" name="razao_social" id="razao_social" value="{{ old('razao_social', $fornecedor->razao_social) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="cnpj" class="block text-gray-700 text-sm font-bold mb-2">CNPJ:</label>
                    <input type="text" name="cnpj" id="cnpj" value="{{ old('cnpj', $fornecedor->cnpj) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="inscricao_estadual" class="block text-gray-700 text-sm font-bold mb-2">Inscrição Estadual:</label>
                    <input type="text" name="inscricao_estadual" id="inscricao_estadual" value="{{ old('inscricao_estadual', $fornecedor->inscricao_estadual) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="telefone" class="block text-gray-700 text-sm font-bold mb-2">Telefone:</label>
                    <input type="text" name="telefone" id="telefone" value="{{ old('telefone', $fornecedor->telefone) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="email" class="block text-gray-700 text-sm font-bold mb-2">E-mail:</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $fornecedor->email) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="endereco" class="block text-gray-700 text-sm font-bold mb-2">Endereço:</label>
                    <input type="text" name="endereco" id="endereco" value="{{ old('endereco', $fornecedor->endereco) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="numero" class="block text-gray-700 text-sm font-bold mb-2">Número:</label>
                    <input type="text" name="numero" id="numero" value="{{ old('numero', $fornecedor->numero) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="complemento" class="block text-gray-700 text-sm font-bold mb-2">Complemento:</label>
                    <input type="text" name="complemento" id="complemento" value="{{ old('complemento', $fornecedor->complemento) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="bairro" class="block text-gray-700 text-sm font-bold mb-2">Bairro:</label>
                    <input type="text" name="bairro" id="bairro" value="{{ old('bairro', $fornecedor->bairro) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="cidade" class="block text-gray-700 text-sm font-bold mb-2">Cidade:</label>
                    <input type="text" name="cidade" id="cidade" value="{{ old('cidade', $fornecedor->cidade) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="estado" class="block text-gray-700 text-sm font-bold mb-2">Estado:</label>
                    <input type="text" name="estado" id="estado" value="{{ old('estado', $fornecedor->estado) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="mb-4">
                    <label for="cep" class="block text-gray-700 text-sm font-bold mb-2">CEP:</label>
                    <input type="text" name="cep" id="cep" value="{{ old('cep', $fornecedor->cep) }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="md:col-span-2 mb-4">
                    <label for="observacoes" class="block text-gray-700 text-sm font-bold mb-2">Observações:</label>
                    <textarea name="observacoes" id="observacoes" rows="4" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">{{ old('observacoes', $fornecedor->observacoes) }}</textarea>
                </div>
            </div>
            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Atualizar Fornecedor
                </button>
                <a href="{{ route('fornecedores.index') }}" class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
                    Voltar para a Lista
                </a>
            </div>
        </form>
    </div>
@endsection 