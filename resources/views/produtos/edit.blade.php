@extends('layouts.painel')

@section('content')
<div class="w-full max-w-xl mx-auto bg-white rounded-2xl shadow-2xl p-10">
    <h1 class="text-2xl font-bold mb-6 text-indigo-800">Editar Produto</h1>
    <form method="POST" action="{{ route('produtos.update', $produto->id) }}" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-semibold text-indigo-700">Nome do Produto</label>
            <input type="text" name="nome" class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2" value="{{ old('nome', $produto->nome) }}" required>
            @error('nome')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-indigo-700">Código</label>
                <input type="text" name="codigo" class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2" value="{{ old('codigo', $produto->codigo) }}">
                @error('codigo')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-indigo-700">Código de Barras</label>
                <input type="text" name="codigo_barras" class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2" value="{{ old('codigo_barras', $produto->codigo_barras) }}">
                @error('codigo_barras')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-indigo-700">Preço de Venda</label>
                <input type="number" step="0.01" name="preco" class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2" value="{{ old('preco', $produto->preco) }}" required>
                @error('preco')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-semibold text-indigo-700">Preço de Custo</label>
                <input type="number" step="0.01" name="preco_custo" class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2" value="{{ old('preco_custo', $produto->preco_custo) }}" required>
                @error('preco_custo')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-semibold text-indigo-700">% Comissão do Produto</label>
                <input type="number" step="0.01" name="comissao_percentual" class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2" value="{{ old('comissao_percentual', $produto->comissao_percentual) }}">
                @error('comissao_percentual')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label class="block text-sm font-semibold text-indigo-700">Quantidade</label>
            <input type="number" name="quantidade" class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2" value="{{ old('quantidade', $produto->quantidade) }}" required>
            @error('quantidade')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="fornecedor_id" class="block text-sm font-semibold text-indigo-700">Fornecedor</label>
            <select name="fornecedor_id" id="fornecedor_id" class="mt-1 block w-full rounded-lg border-2 border-indigo-400 bg-gray-50 shadow focus:border-indigo-600 focus:ring-indigo-500 sm:text-sm px-3 py-2">
                <option value="">-- Selecione um Fornecedor (Opcional) --</option>
                @foreach($fornecedores as $fornecedor)
                    <option value="{{ $fornecedor->id }}" {{ old('fornecedor_id', $produto->fornecedor_id) == $fornecedor->id ? 'selected' : '' }}>
                        {{ $fornecedor->nome_fantasia ?? $fornecedor->razao_social }}
                    </option>
                @endforeach
            </select>
            @error('fornecedor_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="mb-3">
            <label for="estoque_minimo" class="form-label">Estoque Mínimo</label>
            <input type="number" class="form-control" id="estoque_minimo" name="estoque_minimo" value="{{ old('estoque_minimo', $produto->estoque_minimo ?? 0) }}" min="0">
        </div>
        <div class="mb-3">
            <label for="ncm" class="form-label">NCM</label>
            <input type="text" class="form-control" id="ncm" name="ncm" maxlength="8" value="{{ old('ncm', $produto->ncm) }}">
            <small class="text-muted">Digite 8 dígitos, apenas números, sem pontos. <strong>Obrigatório para emissão de NFe.</strong></small>
        </div>
        <div class="mb-3">
            <label for="cfop" class="form-label">CFOP</label>
            <input type="text" class="form-control" id="cfop" name="cfop" maxlength="4" value="{{ old('cfop', $produto->cfop) }}">
            <small class="text-muted">Digite 4 dígitos, apenas números, sem pontos. <strong>Obrigatório para emissão de NFe.</strong></small>
        </div>
        <div class="mb-3">
            <label for="unidade" class="form-label">Unidade</label>
            <input type="text" class="form-control" id="unidade" name="unidade" maxlength="6" value="{{ old('unidade', $produto->unidade) }}" placeholder="Ex: UN, PC, KG">
            <small class="text-muted"><strong>Obrigatório para emissão de NFe.</strong></small>
        </div>
        <div class="mb-3">
            <label for="cest" class="form-label">CEST</label>
            <input type="text" class="form-control" id="cest" name="cest" maxlength="7" value="{{ old('cest', $produto->cest) }}">
        </div>
        <div class="mb-3">
            <label for="origem" class="form-label">Origem</label>
            <input type="text" class="form-control" id="origem" name="origem" maxlength="2" value="{{ old('origem', $produto->origem) }}" placeholder="Ex: 0, 1, 2...">
        </div>
        <div class="flex flex-col md:flex-row gap-4 mt-4">
            <button type="button" onclick="abrirModalNfe()" class="w-full py-2 px-4 bg-yellow-500 text-white font-bold rounded-lg hover:bg-yellow-600 transition flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Consultar NFe
            </button>
            <button type="button" onclick="window.open('{{ route('imprimir.etiqueta-unica', $produto->id) }}', '_blank');" class="w-full py-2 px-4 bg-blue-500 text-white font-bold rounded-lg hover:bg-blue-600 transition flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                Imprimir Etiqueta
            </button>
        </div>
        <div class="mt-6">
            <button type="submit" class="w-full py-2 px-4 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 transition">Salvar Alterações</button>
        </div>
    </form>
</div>
@endsection 