@extends('layouts.painel')

@section('content')
<div class="p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <a href="{{ route('relatorios.index') }}" class="btn btn-secondary me-3">
                <i class="fas fa-arrow-left"></i> Voltar aos Relatórios
            </a>
            <h2 class="mb-0">Relatório de Vendas</h2>
        </div>
        <a href="{{ route('vendas.index') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nova Venda
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Vendas Realizadas</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Data</th>
                            <th>Cliente</th>
                            <th>Tipo</th>
                            <th>Valor Total</th>
                            <th>NFe</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vendas as $venda)
                            <tr>
                                <td>{{ $venda->id }}</td>
                                <td>{{ \Carbon\Carbon::parse($venda->created_at)->format('d/m/Y H:i') }}</td>
                                <td>{{ $venda->cliente->nome ?? 'N/A' }}</td>
                                <td>
                                    @if($venda->tipo === 'venda')
                                        <span class="badge bg-success">Venda</span>
                                    @else
                                        <span class="badge bg-info">Orçamento</span>
                                    @endif
                                </td>
                                <td>R$ {{ number_format($venda->valor_total, 2, ',', '.') }}</td>
                                <td>
                                    @if($venda->nfe_emitida)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check"></i> Emitida
                                        </span>
                                        @if($venda->nfe_chave)
                                            <br><small class="text-muted">{{ substr($venda->nfe_chave, 0, 20) }}...</small>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-times"></i> Não Emitida
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <!-- Comprovante/Orçamento -->
                                        @if($venda->tipo === 'venda')
                                            <a href="{{ route('vendas.comprovante-pdf', $venda->id) }}" 
                                               class="btn btn-sm btn-outline-primary" 
                                               target="_blank"
                                               title="Comprovante">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                        @else
                                            <a href="{{ route('vendas.orcamento-pdf', $venda->id) }}" 
                                               class="btn btn-sm btn-outline-info" 
                                               target="_blank"
                                               title="Orçamento">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                        @endif

                                        <!-- Segunda Via DANFE (apenas para vendas com NFe) -->
                                        @if($venda->tipo === 'venda' && $venda->nfe_emitida)
                                            <button type="button" 
                                                    class="btn btn-sm btn-outline-success"
                                                    onclick="baixarSegundaViaDANFE({{ $venda->id }})"
                                                    title="Segunda Via DANFE">
                                                <i class="fas fa-download"></i>
                                            </button>
                                        @endif

                                        <!-- Detalhes da Venda -->
                                        <button type="button" 
                                                class="btn btn-sm btn-outline-secondary"
                                                onclick="verDetalhesVenda({{ $venda->id }})"
                                                title="Detalhes">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    <i class="fas fa-inbox fa-2x mb-2"></i>
                                    <br>Nenhuma venda encontrada
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($vendas->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $vendas->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal de Detalhes da Venda -->
<div class="modal fade" id="modalDetalhesVenda" tabindex="-1" aria-labelledby="modalDetalhesVendaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalDetalhesVendaLabel">Detalhes da Venda</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalDetalhesVendaBody">
                <!-- Conteúdo será carregado via AJAX -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
            </div>
        </div>
    </div>
</div>

<script>
function baixarSegundaViaDANFE(vendaId) {
    const danfeUrl = `/vendas/${vendaId}/download-danfe`;
    
    console.log('Baixando segunda via do DANFE:', danfeUrl);
    
    // Criar link temporário para download
    const link = document.createElement('a');
    link.href = danfeUrl;
    link.download = 'DANFE_SegundaVia_' + vendaId + '.pdf';
    link.style.display = 'none';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    // Mostrar mensagem de sucesso
    const alertDiv = document.createElement('div');
    alertDiv.className = 'alert alert-success alert-dismissible fade show';
    alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; right:20px;';
    alertDiv.innerHTML = `
        <i class="fas fa-check-circle"></i> Segunda via do DANFE iniciada!
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(alertDiv);
    
    // Remover alerta após 3 segundos
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.parentNode.removeChild(alertDiv);
        }
    }, 3000);
}

function verDetalhesVenda(vendaId) {
    // Aqui você pode implementar a lógica para carregar os detalhes da venda
    // Por enquanto, vou mostrar uma mensagem simples
    const modalBody = document.getElementById('modalDetalhesVendaBody');
    modalBody.innerHTML = `
        <div class="text-center">
            <div class="spinner-border" role="status">
                <span class="visually-hidden">Carregando...</span>
            </div>
            <p class="mt-2">Carregando detalhes da venda ${vendaId}...</p>
        </div>
    `;
    
    const modal = new bootstrap.Modal(document.getElementById('modalDetalhesVenda'));
    modal.show();
    
    // Aqui você pode fazer uma requisição AJAX para buscar os detalhes
    // fetch(`/vendas/${vendaId}/detalhes`)
    //     .then(response => response.json())
    //     .then(data => {
    //         modalBody.innerHTML = data.html;
    //     });
}
</script>
@endsection 