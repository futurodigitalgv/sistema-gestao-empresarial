@extends('layouts.painel')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center">
            <a href="{{ route('relatorios.index') }}" class="btn btn-secondary me-3">
                <i class="fas fa-arrow-left"></i> Voltar aos Relatórios
            </a>
            <h2 class="mb-0">Clientes Mais Frequentes (Fidelidade)</h2>
        </div>
        <a href="{{ route('relatorios.clientesFrequentes.pdf', request()->all()) }}" target="_blank" class="btn btn-outline-info shadow-sm">
            <i class="fas fa-print"></i> Imprimir
        </a>
    </div>
    <form method="GET" class="row g-3 mb-4 align-items-end">
        <div class="col-md-4">
            <label for="nome" class="form-label">Nome do Cliente</label>
            <input type="text" class="form-control" id="nome" name="nome" value="{{ request('nome') }}" placeholder="Buscar por nome...">
        </div>
        <div class="col-md-4">
            <label for="telefone" class="form-label">Telefone</label>
            <input type="text" class="form-control" id="telefone" name="telefone" value="{{ request('telefone') }}" placeholder="Buscar por telefone...">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-info w-100">Filtrar</button>
        </div>
    </form>
    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>Nome</th>
                <th>Telefone</th>
                <th>Total de Compras</th>
                <th>Volume de Compras</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clientes as $cliente)
                <tr>
                    <td>{{ $cliente->nome }}</td>
                    <td>{{ $cliente->telefone }}</td>
                    <td>{{ $cliente->total_compras }}</td>
                    <td>R$ {{ number_format($cliente->volume_compras, 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection 