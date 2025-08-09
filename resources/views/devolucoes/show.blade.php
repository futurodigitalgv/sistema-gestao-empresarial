@extends('layouts.painel')

@section('content')
    <div class="p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Devolução #{{ $devolucao->id }}</h2>
            <div>
                <a href="{{ route('devolucoes.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
                @if($devolucao->status === 'pendente')
                    <a href="{{ route('devolucoes.edit', $devolucao) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Editar
                    </a>
                @endif
            </div>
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

        <div class="row">
            <!-- Informações Gerais -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Informações Gerais</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>ID:</strong></td>
                                <td>{{ $devolucao->id }}</td>
                            </tr>
                            <tr>
                                <td><strong>Venda:</strong></td>
                                <td>
                                                            Venda #{{ $devolucao->venda_id }}
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Cliente:</strong></td>
                                <td>{{ $devolucao->cliente->nome }}</td>
                            </tr>
                            <tr>
                                <td><strong>Data da Devolução:</strong></td>
                                <td>{{ $devolucao->data_devolucao->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tipo:</strong></td>
                                <td>
                                    <span class="badge bg-info">{{ $devolucao->tipo_label }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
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
                            </tr>
                            <tr>
                                <td><strong>Valor Total:</strong></td>
                                <td><strong>R$ {{ number_format($devolucao->valor_total, 2, ',', '.') }}</strong></td>
                            </tr>
                            <tr>
                                <td><strong>NFe:</strong></td>
                                <td>
                                    @if($devolucao->gerar_nfe)
                                        @if($devolucao->nfe_status === 'emitida')
                                            <span class="badge bg-success">{{ $devolucao->nfe_status_label }}</span>
                                            @if($devolucao->nfe_numero)
                                                <br><small>Número: {{ $devolucao->nfe_numero }}</small>
                                            @endif
                                        @elseif($devolucao->nfe_status === 'pendente')
                                            <span class="badge bg-warning">{{ $devolucao->nfe_status_label }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $devolucao->nfe_status_label }}</span>
                                        @endif
                                    @else
                                        <span class="badge bg-light text-dark">Não solicitada</span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Motivo e Observações</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label"><strong>Motivo:</strong></label>
                            <p class="mb-0">{{ $devolucao->motivo }}</p>
                        </div>
                        @if($devolucao->observacoes)
                            <div>
                                <label class="form-label"><strong>Observações:</strong></label>
                                <p class="mb-0">{{ $devolucao->observacoes }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Itens da Devolução -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Itens da Devolução</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Produto</th>
                                        <th>Quantidade</th>
                                        <th>Valor Unit.</th>
                                        <th>Valor Total</th>
                                        <th>Estoque Ajustado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($devolucao->itens as $item)
                                        <tr>
                                            <td>
                                                <strong>{{ $item->produto->nome }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $item->motivo_item }}</small>
                                                @if($item->observacoes_item)
                                                    <br>
                                                    <small class="text-muted">{{ $item->observacoes_item }}</small>
                                                @endif
                                            </td>
                                            <td>{{ $item->quantidade }}</td>
                                            <td>R$ {{ number_format($item->valor_unitario, 2, ',', '.') }}</td>
                                            <td>R$ {{ number_format($item->valor_total, 2, ',', '.') }}</td>
                                            <td>
                                                @if($item->estoque_ajustado)
                                                    <span class="badge bg-success">Sim</span>
                                                @else
                                                    <span class="badge bg-warning">Não</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Ações -->
                @if($devolucao->status === 'pendente')
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">Ações</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <form action="{{ route('devolucoes.aprovar', $devolucao) }}" method="POST" 
                                      onsubmit="return confirm('Tem certeza que deseja aprovar esta devolução? O estoque será ajustado automaticamente.')">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="fas fa-check"></i> Aprovar Devolução
                                    </button>
                                </form>
                                
                                <form action="{{ route('devolucoes.rejeitar', $devolucao) }}" method="POST" 
                                      onsubmit="return confirm('Tem certeza que deseja rejeitar esta devolução?')">
                                    @csrf
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-times"></i> Rejeitar Devolução
                                    </button>
                                </form>
                                
                                <form action="{{ route('devolucoes.destroy', $devolucao) }}" method="POST" 
                                      onsubmit="return confirm('Tem certeza que deseja excluir esta devolução?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger">
                                        <i class="fas fa-trash"></i> Excluir Devolução
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Informações Adicionais -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Informações Adicionais</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Criado em:</strong> {{ $devolucao->created_at->format('d/m/Y H:i:s') }}</p>
                                <p><strong>Última atualização:</strong> {{ $devolucao->updated_at->format('d/m/Y H:i:s') }}</p>
                            </div>
                            <div class="col-md-6">
                                @if($devolucao->nfe_chave)
                                    <p><strong>Chave NFe:</strong> {{ $devolucao->nfe_chave }}</p>
                                @endif
                                <p><strong>Total de itens:</strong> {{ $devolucao->itens->count() }}</p>
                                <p><strong>Itens com estoque ajustado:</strong> {{ $devolucao->itens->where('estoque_ajustado', true)->count() }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection 