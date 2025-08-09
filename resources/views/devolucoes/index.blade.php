@extends('layouts.painel')

@section('content')
    <div class="p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Gestão de Devoluções</h2>
            <a href="{{ route('devolucoes.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nova Devolução
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Filtros -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Filtros</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <label for="status_filter" class="form-label">Status</label>
                        <select id="status_filter" class="form-select">
                            <option value="">Todos</option>
                            <option value="pendente">Pendente</option>
                            <option value="aprovada">Aprovada</option>
                            <option value="rejeitada">Rejeitada</option>
                            <option value="concluida">Concluída</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="tipo_filter" class="form-label">Tipo</label>
                        <select id="tipo_filter" class="form-select">
                            <option value="">Todos</option>
                            <option value="devolucao">Devolução</option>
                            <option value="troca">Troca</option>
                            <option value="estorno">Estorno</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="data_inicio" class="form-label">Data Início</label>
                        <input type="date" id="data_inicio" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label for="data_fim" class="form-label">Data Fim</label>
                        <input type="date" id="data_fim" class="form-control">
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabela de Devoluções -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Lista de Devoluções</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Venda</th>
                                <th>Cliente</th>
                                <th>Data</th>
                                <th>Tipo</th>
                                <th>Status</th>
                                <th>Valor Total</th>
                                <th>NFe</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($devolucoes as $devolucao)
                                <tr>
                                    <td>{{ $devolucao->id }}</td>
                                    <td>
                                        Venda #{{ $devolucao->venda_id }}
                                    </td>
                                    <td>{{ $devolucao->cliente->nome }}</td>
                                    <td>{{ $devolucao->data_devolucao->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $devolucao->tipo_label }}</span>
                                    </td>
                                    <td>
                                        @if($devolucao->status === 'pendente')
                                            <span class="badge bg-warning">{{ $devolucao->status_label }}</span>
                                        @elseif($devolucao->status === 'aprovada')
                                            <span class="badge bg-success">{{ $devolucao->status_label }}</span>
                                        @elseif($devolucao->status === 'rejeitada')
                                            <span class="badge bg-danger">{{ $devolucao->status_label }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $devolucao->status_label }}</span>
                                        @endif
                                    </td>
                                    <td>R$ {{ number_format($devolucao->valor_total, 2, ',', '.') }}</td>
                                    <td>
                                        @if($devolucao->gerar_nfe)
                                            @if($devolucao->nfe_status === 'emitida')
                                                <span class="badge bg-success">{{ $devolucao->nfe_status_label }}</span>
                                            @elseif($devolucao->nfe_status === 'pendente')
                                                <span class="badge bg-warning">{{ $devolucao->nfe_status_label }}</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $devolucao->nfe_status_label }}</span>
                                            @endif
                                        @else
                                            <span class="badge bg-light text-dark">Não solicitada</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('devolucoes.show', $devolucao) }}" 
                                               class="btn btn-sm btn-info" title="Visualizar">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            
                                            @if($devolucao->status === 'pendente')
                                                <a href="{{ route('devolucoes.edit', $devolucao) }}" 
                                                   class="btn btn-sm btn-warning" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                
                                                <form action="{{ route('devolucoes.aprovar', $devolucao) }}" 
                                                      method="POST" class="d-inline" 
                                                      onsubmit="return confirm('Tem certeza que deseja aprovar esta devolução?')">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success" title="Aprovar">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                
                                                <form action="{{ route('devolucoes.rejeitar', $devolucao) }}" 
                                                      method="POST" class="d-inline" 
                                                      onsubmit="return confirm('Tem certeza que deseja rejeitar esta devolução?')">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Rejeitar">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                                
                                                <form action="{{ route('devolucoes.destroy', $devolucao) }}" 
                                                      method="POST" class="d-inline" 
                                                      onsubmit="return confirm('Tem certeza que deseja excluir esta devolução?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" title="Excluir">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">Nenhuma devolução encontrada.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Filtros
            const statusFilter = document.getElementById('status_filter');
            const tipoFilter = document.getElementById('tipo_filter');
            const dataInicio = document.getElementById('data_inicio');
            const dataFim = document.getElementById('data_fim');

            function aplicarFiltros() {
                const status = statusFilter.value;
                const tipo = tipoFilter.value;
                const inicio = dataInicio.value;
                const fim = dataFim.value;

                // Aqui você pode implementar a lógica de filtro
                // Por enquanto, vamos apenas recarregar a página com os filtros
                const params = new URLSearchParams();
                if (status) params.append('status', status);
                if (tipo) params.append('tipo', tipo);
                if (inicio) params.append('data_inicio', inicio);
                if (fim) params.append('data_fim', fim);

                window.location.search = params.toString();
            }

            statusFilter.addEventListener('change', aplicarFiltros);
            tipoFilter.addEventListener('change', aplicarFiltros);
            dataInicio.addEventListener('change', aplicarFiltros);
            dataFim.addEventListener('change', aplicarFiltros);
        });
    </script>
    @endsection
@endsection 