@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center">
            <a href="{{ route('relatorios.index') }}" class="btn btn-secondary me-3">
                <i class="bi bi-arrow-left"></i> Voltar aos Relatórios
            </a>
            <h2 class="mb-0">Contas a Receber <small class="text-muted">(Vendas e Ordens de Serviço)</small></h2>
        </div>
    </div>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($agrupado->isEmpty())
        <div class="alert alert-info">Nenhuma conta a receber encontrada.</div>
    @else
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Cliente</th>
                        <th>Descrição</th>
                        <th>Parcela</th>
                        <th>Valor</th>
                        <th>Vencimento</th>
                        <th>Status</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($agrupado as $key => $parcelas)
                    @php
                        $cliente = $parcelas->first()->cliente;
                        $primeiraParcela = $parcelas->first();
                        $tipo = $primeiraParcela->venda_id ? 'venda' : 'ordem';
                        $descricao = '';
                        
                        if ($tipo === 'venda') {
                            $venda = $primeiraParcela->venda;
                            $descricao = $venda->itens->map(function($item) {
                                return $item->produto->nome ?? '';
                            })->implode(', ');
                        } else {
                            $ordem = $primeiraParcela->ordemServico;
                            $descricao = 'Ordem de Serviço #' . $ordem->id . ' - ' . $ordem->descricao_servico;
                        }
                    @endphp
                    @foreach($parcelas as $parcela)
                        <tr>
                            <td>{{ $cliente->nome }}</td>
                            <td>
                                @if($tipo === 'venda')
                                    <span class="badge bg-primary">Venda</span>
                                @else
                                    <span class="badge bg-info">Ordem de Serviço</span>
                                @endif
                                {{ $descricao }}
                            </td>
                            <td>{{ $parcela->numero_parcela }}</td>
                            <td>R$ {{ number_format($parcela->valor_parcela, 2, ',', '.') }}</td>
                            <td>{{ \Carbon\Carbon::parse($parcela->data_vencimento)->format('d/m/Y') }}</td>
                            <td>
                                @if($parcela->status == 'pago')
                                    <span class="badge bg-success">Pago</span>
                                @elseif($parcela->data_vencimento < now()->toDateString())
                                    <span class="badge bg-danger">Atrasado</span>
                                @else
                                    <span class="badge bg-warning text-dark">Pendente</span>
                                @endif
                            </td>
                            <td>
                                @if($parcela->status != 'pago')
                                <form method="POST" action="{{ route('relatorios.pagarParcela', $parcela->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Marcar esta parcela como paga?')">Marcar como Pago</button>
                                </form>
                                @else
                                    <i class="bi bi-check-circle-fill text-success"></i>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-4 text-end">
            <h4>Total a Receber: <span class="text-primary">R$ {{ number_format($total, 2, ',', '.') }}</span></h4>
        </div>
    @endif
</div>
@endsection 