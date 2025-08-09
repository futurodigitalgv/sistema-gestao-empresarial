@extends('layouts.painel')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center">
            <a href="{{ route('relatorios.index') }}" class="btn btn-secondary me-3">
                <i class="fas fa-arrow-left"></i> Voltar aos Relatórios
            </a>
            <h2 class="mb-0">Relatório de Comissão</h2>
        </div>
        <div class="d-flex gap-2">
            <form method="GET" class="d-flex gap-2">
                <input type="date" name="data_inicial" class="form-control" value="{{ $data_inicial }}">
                <input type="date" name="data_final" class="form-control" value="{{ $data_final }}">
                <button type="submit" class="btn btn-primary">Filtrar</button>
            </form>
            <a href="{{ route('relatorios.comissao.pdf', ['data_inicial' => $data_inicial, 'data_final' => $data_final]) }}" target="_blank" class="btn btn-outline-dark shadow-sm">
                <i class="fas fa-print"></i> Imprimir
            </a>
        </div>
    </div>
    @foreach($relatorio as $usuario)
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                Usuário: <b>{{ $usuario['usuario']->name ?? $usuario['usuario']->nome }}</b>
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Quantidade</th>
                            <th>Subtotal</th>
                            <th>Comissão (%)</th>
                            <th>Comissão (R$)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($usuario['produtos'] as $produto)
                            <tr>
                                <td>{{ $produto['nome'] }}</td>
                                <td>{{ $produto['quantidade'] }}</td>
                                <td>R$ {{ number_format($produto['subtotal'], 2, ',', '.') }}</td>
                                <td>{{ $produto['comissao_percentual'] }}%</td>
                                <td>R$ {{ number_format($produto['comissao'], 2, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="table-info">
                            <th colspan="2">Total de Vendas</th>
                            <th>R$ {{ number_format($usuario['total_vendas'], 2, ',', '.') }}</th>
                            <th>Total Comissão</th>
                            <th>R$ {{ number_format($usuario['total_comissao'], 2, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    @endforeach
</div>
@endsection 