@extends('layouts.painel')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center">
            <a href="{{ route('relatorios.index') }}" class="btn btn-secondary me-3">
                <i class="fas fa-arrow-left"></i> Voltar aos Relatórios
            </a>
            <h2 class="mb-0">Produtos Abaixo do Estoque Mínimo</h2>
        </div>
        <a href="{{ route('relatorios.produtosAbaixoMinimo.pdf', request()->all()) }}" target="_blank" class="btn btn-outline-danger shadow-sm">
            <i class="fas fa-print"></i> Imprimir
        </a>
    </div>
    <form method="GET" class="row g-3 mb-4 align-items-end">
        <div class="col-md-4">
            <label for="nome" class="form-label">Nome do Produto</label>
            <input type="text" class="form-control" id="nome" name="nome" value="{{ request('nome') }}" placeholder="Buscar por nome...">
        </div>
        <div class="col-md-4">
            <label for="fornecedor_id" class="form-label">Fornecedor</label>
            <select class="form-select" id="fornecedor_id" name="fornecedor_id">
                <option value="">Todos</option>
                @foreach($fornecedores as $fornecedor)
                    <option value="{{ $fornecedor->id }}" {{ request('fornecedor_id') == $fornecedor->id ? 'selected' : '' }}>{{ $fornecedor->nome_fantasia }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-danger w-100">Filtrar</button>
        </div>
    </form>
    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>Nome</th>
                <th>Fornecedor</th>
                <th>Preço Venda</th>
                <th>Preço Custo</th>
                <th>Estoque</th>
                <th>Estoque Mínimo</th>
                <th>Sugestão de Compra</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produtos as $produto)
                <tr>
                    <td>{{ $produto->nome }}</td>
                    <td>{{ $produto->fornecedor->nome_fantasia ?? '-' }}</td>
                    <td>R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($produto->preco_custo, 2, ',', '.') }}</td>
                    <td>{{ $produto->quantidade }}</td>
                    <td>{{ $produto->estoque_minimo }}</td>
                    <td>
                        @php
                            $media30d = $produto->vendaItems()->whereHas('venda', function($q) {
                                $q->where('tipo', 'venda')->whereDate('created_at', '>=', now()->subDays(30));
                            })->sum('quantidade') / 30;
                            $sugestao = max(0, ceil($produto->estoque_minimo + $media30d - $produto->quantidade));
                        @endphp
                        {{ $sugestao }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection 