@extends('layouts.painel')

@section('content')
<div class="w-full max-w-xl mx-auto bg-white rounded-2xl shadow-2xl p-10">
    <h1 class="text-2xl font-bold mb-6 text-indigo-800">Cadastro de Produto</h1>
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif
    <form method="POST" action="{{ route('produtos.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-semibold text-indigo-700">Nome do Produto</label>
            <input type="text" name="nome" class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2" value="{{ old('nome') }}" required>
            @error('nome')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-indigo-700">Código</label>
                <input type="text" name="codigo" class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2" value="{{ old('codigo') }}">
                @error('codigo')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-indigo-700">Código de Barras</label>
                <input type="text" name="codigo_barras" class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2" value="{{ old('codigo_barras') }}">
                @error('codigo_barras')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-indigo-700">Preço de Venda</label>
                <input type="number" step="0.01" name="preco" class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2" value="{{ old('preco') }}" required>
                @error('preco')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-indigo-700">Preço de Custo</label>
                <input type="number" step="0.01" name="preco_custo" class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2" value="{{ old('preco_custo') }}" required>
                @error('preco_custo')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-indigo-700">% Comissão do Produto</label>
                <input type="number" step="0.01" name="comissao_percentual" class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2" value="{{ old('comissao_percentual') }}">
                @error('comissao_percentual')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label class="block text-sm font-semibold text-indigo-700">Quantidade</label>
            <input type="number" name="quantidade" class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2" value="{{ old('quantidade', 0) }}" required>
            @error('quantidade')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="fornecedor_id" class="block text-sm font-semibold text-indigo-700">Fornecedor</label>
            <select name="fornecedor_id" id="fornecedor_id" class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2">
                <option value="">-- Selecione um Fornecedor (Opcional) --</option>
                @foreach($fornecedores as $fornecedor)
                    <option value="{{ $fornecedor->id }}" {{ old('fornecedor_id') == $fornecedor->id ? 'selected' : '' }}>
                        {{ $fornecedor->nome_fantasia ?? $fornecedor->razao_social }}
                    </option>
                @endforeach
            </select>
            @error('fornecedor_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="mb-3">
            <label for="estoque_minimo" class="form-label">Estoque Mínimo</label>
            <input type="number" class="form-control" id="estoque_minimo" name="estoque_minimo" value="{{ old('estoque_minimo', 0) }}" min="0">
        </div>
        <div class="mb-3">
            <label for="ncm" class="form-label">NCM</label>
            <input type="text" class="form-control" id="ncm" name="ncm" maxlength="8" pattern="\d{8}" placeholder="Ex: 39199000 (8 dígitos, só números)">
            <small class="text-muted">Digite 8 dígitos, apenas números, sem pontos. <strong>Obrigatório para emissão de NFe.</strong></small>
        </div>
        <div class="mb-3">
            <label for="cfop" class="form-label">CFOP</label>
            <input type="text" class="form-control" id="cfop" name="cfop" maxlength="4" pattern="\d{4}" placeholder="Ex: 5102 (4 dígitos, só números)">
            <small class="text-muted">Digite 4 dígitos, apenas números, sem pontos. <strong>Obrigatório para emissão de NFe.</strong></small>
        </div>
        <div class="mb-3">
            <label for="unidade" class="form-label">Unidade</label>
            <input type="text" class="form-control" id="unidade" name="unidade" maxlength="6" placeholder="Ex: UN, PC, KG">
            <small class="text-muted"><strong>Obrigatório para emissão de NFe.</strong></small>
        </div>
        <div class="mb-3">
            <label for="cest" class="form-label">CEST</label>
            <input type="text" class="form-control" id="cest" name="cest" maxlength="7">
        </div>
        <div class="mb-3">
            <label for="origem" class="form-label">Origem</label>
            <input type="text" class="form-control" id="origem" name="origem" maxlength="2" placeholder="Ex: 0, 1, 2...">
        </div>
        <div class="mt-6">
            <button type="submit" class="w-full py-2 px-4 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 transition">Cadastrar Produto</button>
        </div>
    </form>
</div>
@endsection 