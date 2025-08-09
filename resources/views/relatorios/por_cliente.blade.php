@extends('layouts.painel')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center">
            <a href="{{ route('relatorios.index') }}" class="btn btn-secondary me-3">
                <i class="fas fa-arrow-left"></i> Voltar aos Relatórios
            </a>
            <h2 class="mb-0">Relatório por Cliente</h2>
        </div>
        <a href="{{ route('relatorios.porCliente.pdf', ['cliente_id' => $cliente_id, 'data_inicial' => $data_inicial, 'data_final' => $data_final]) }}" target="_blank" class="btn btn-outline-dark shadow-sm">
            <i class="fas fa-print"></i> Imprimir
        </a>
    </div>
    <form method="GET" class="row g-3 mb-4 align-items-end">
        <div class="col-md-4">
            <label for="cliente_nome" class="form-label">Cliente</label>
            <input type="text" class="form-control" id="cliente_nome" name="cliente_nome" value="{{ $cliente ? $cliente->nome : '' }}" autocomplete="off" placeholder="Digite o nome do cliente...">
            <input type="hidden" id="cliente_id" name="cliente_id" value="{{ $cliente_id }}">
            <div id="clienteResultados" class="list-group position-absolute w-100" style="z-index: 10;"></div>
        </div>
        <div class="col-md-3">
            <label for="data_inicial" class="form-label">Data Inicial</label>
            <input type="date" class="form-control" id="data_inicial" name="data_inicial" value="{{ $data_inicial }}">
        </div>
        <div class="col-md-3">
            <label for="data_final" class="form-label">Data Final</label>
            <input type="date" class="form-control" id="data_final" name="data_final" value="{{ $data_final }}">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Gerar</button>
        </div>
    </form>
    @if($cliente)
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">Vendas para {{ $cliente->nome }}</div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Produto</th>
                            <th>Valor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $totalVendas = 0; @endphp
                        @foreach ($vendas as $venda)
                            @foreach ($venda->itens as $item)
                                <tr>
                                    <td>{{ $venda->created_at->format('d/m/Y') }}</td>
                                    <td>{{ $item->produto->nome ?? '-' }}</td>
                                    <td>R$ {{ number_format($item->subtotal, 2, ',', '.') }}</td>
                                </tr>
                                @php $totalVendas += $item->subtotal; @endphp
                            @endforeach
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="2">Total Vendas</th>
                            <th>R$ {{ number_format($totalVendas, 2, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="card mb-4">
            <div class="card-header bg-success text-white">Ordens de Serviço para {{ $cliente->nome }}</div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Descrição</th>
                            <th>Valor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $totalOS = 0; @endphp
                        @foreach ($ordens as $os)
                            <tr>
                                <td>{{ $os->created_at->format('d/m/Y') }}</td>
                                <td>{{ $os->descricao_servico }}</td>
                                <td>R$ {{ number_format($os->orcamento, 2, ',', '.') }}</td>
                            </tr>
                            @php $totalOS += $os->orcamento; @endphp
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="2">Total O.S.</th>
                            <th>R$ {{ number_format($totalOS, 2, ',', '.') }}</th>
                        </tr>
                        <tr class="table-info">
                            <th colspan="2">Total Geral</th>
                            <th>R$ {{ number_format($totalVendas + $totalOS, 2, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    @endif
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('cliente_nome');
        const resultados = document.getElementById('clienteResultados');
        const inputId = document.getElementById('cliente_id');
        let timeout = null;
        input.addEventListener('input', function() {
            clearTimeout(timeout);
            const query = this.value.trim();
            if (query.length < 3) {
                resultados.innerHTML = '';
                resultados.style.display = 'none';
                return;
            }
            timeout = setTimeout(() => {
                fetch(`/clientes/search?query=${query}`)
                    .then(res => res.json())
                    .then(data => {
                        resultados.innerHTML = '';
                        if (data.length > 0) {
                            data.forEach(cliente => {
                                const item = document.createElement('a');
                                item.href = '#';
                                item.className = 'list-group-item list-group-item-action';
                                item.textContent = cliente.nome + (cliente.cpf_cnpj ? ` (${cliente.cpf_cnpj})` : '');
                                item.onclick = function(e) {
                                    e.preventDefault();
                                    input.value = cliente.nome;
                                    inputId.value = cliente.id;
                                    resultados.innerHTML = '';
                                    resultados.style.display = 'none';
                                };
                                resultados.appendChild(item);
                            });
                            resultados.style.display = 'block';
                        } else {
                            resultados.innerHTML = '<div class="list-group-item">Nenhum cliente encontrado.</div>';
                            resultados.style.display = 'block';
                        }
                    });
            }, 300);
        });
        document.addEventListener('click', function(e) {
            if (!input.contains(e.target) && !resultados.contains(e.target)) {
                resultados.innerHTML = '';
                resultados.style.display = 'none';
            }
        });
    });
</script>
@endsection 