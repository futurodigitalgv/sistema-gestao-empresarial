@extends('layouts.painel')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center">
            <a href="{{ route('relatorios.index') }}" class="btn btn-secondary me-3">
                <i class="fas fa-arrow-left"></i> Voltar aos Relatórios
            </a>
            <h2 class="mb-0">Relatório de Vendas</h2>
        </div>
        <a href="{{ route('relatorios.vendas.pdf', ['data_inicial' => $data_inicial, 'data_final' => $data_final]) }}" target="_blank" class="btn btn-outline-dark shadow-sm">
            <i class="fas fa-print"></i> Imprimir
        </a>
    </div>
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-4">
            <label for="data_inicial" class="form-label">Data Inicial</label>
            <input type="date" class="form-control" id="data_inicial" name="data_inicial" value="{{ $data_inicial }}">
        </div>
        <div class="col-md-4">
            <label for="data_final" class="form-label">Data Final</label>
            <input type="date" class="form-control" id="data_final" name="data_final" value="{{ $data_final }}">
        </div>
        <div class="col-md-4 align-self-end">
            <button type="submit" class="btn btn-primary">Filtrar</button>
        </div>
    </form>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Data</th>
                <th>Produto</th>
                <th>Valor</th>
                <th>Usuário</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @php $total = 0; @endphp
            @foreach ($vendas as $venda)
                @foreach ($venda->itens as $item)
                    <tr>
                        <td>{{ $venda->created_at->format('d/m/Y') }}</td>
                        <td>{{ $item->produto->nome ?? '-' }}</td>
                        <td>R$ {{ number_format($item->subtotal, 2, ',', '.') }}</td>
                        <td>{{ $venda->user->name ?? $venda->user->nome ?? '-' }}</td>
                        <td>
                            @if($venda->status !== 'cancelado')
                                <button onclick="cancelarVenda({{ $venda->id }})" title="Cancelar venda" class="btn btn-sm btn-outline-danger me-2">
                                    <i class="fas fa-times"></i>
                                </button>
                            @else
                                <span class="badge bg-danger me-2" title="Venda cancelada">Cancelada</span>
                            @endif
                            <a href="{{ route('vendas.comprovante-pdf', $venda->id) }}" target="_blank" title="Imprimir comprovante" class="text-secondary me-2">
                                <i class="fas fa-print"></i>
                            </a>
                            @if($venda->nfe_emitida)
                                <a href="{{ route('vendas.baixarNfePdf', $venda->id) }}" target="_blank" title="Baixar NFe PDF" class="text-success me-2">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                                <a href="{{ route('vendas.danfeOficial', $venda->id) }}" target="_blank" title="Baixar DANFE Oficial" class="text-danger me-2">
                                    <i class="fas fa-file-invoice"></i>
                                </a>
                                <a href="{{ route('vendas.baixarNfeXml', $venda->id) }}" target="_blank" title="Baixar NFe XML" class="text-primary">
                                    <i class="fas fa-file-code"></i>
                                </a>
                            @else
                                <span class="text-muted" title="NFe não emitida">
                                    <i class="fas fa-times-circle"></i>
                                </span>
                            @endif
                        </td>
                    </tr>
                    @php $total += $item->subtotal; @endphp
                @endforeach
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="2">Total</th>
                <th colspan="2">R$ {{ number_format($total, 2, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>
</div>

<!-- Script para cancelar venda -->
<script>
function cancelarVenda(vendaId) {
    if (confirm('Tem certeza que deseja cancelar esta venda? Esta ação não pode ser desfeita. A quantidade dos produtos será revertida.')) {
        // Mostrar loading
        const btn = event.target.closest('button');
        const originalHtml = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        btn.disabled = true;

        fetch(`/vendas/${vendaId}/cancelar`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload(); // Recarregar a página para atualizar o status
            } else {
                alert('Erro: ' + data.message);
                // Restaurar botão
                btn.innerHTML = originalHtml;
                btn.disabled = false;
            }
        })
        .catch(error => {
            console.error('Erro:', error);
            alert('Erro ao cancelar venda. Tente novamente.');
            // Restaurar botão
            btn.innerHTML = originalHtml;
            btn.disabled = false;
        });
    }
}
</script>
@endsection 