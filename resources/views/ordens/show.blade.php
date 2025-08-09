@extends('layouts.painel')

@section('content')
    <div class="p-4">
        <h2 class="mb-4">Visualizar Ordem de Serviço #{{ $ordemServico->id }}</h2>

        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">
                Dados do Cliente
            </div>
            <div class="card-body">
                <p><strong>Nome:</strong> {{ $ordemServico->cliente->nome ?? '-' }}</p>
                <p><strong>Email:</strong> {{ $ordemServico->cliente->email ?? '-' }}</p>
                <p><strong>Telefone:</strong> {{ $ordemServico->cliente->telefone ?? '-' }}</p>
            </div>
        </div>

        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">
                Detalhes da Ordem de Serviço
            </div>
            <div class="card-body">
                <p><strong>Descrição do Serviço:</strong> {{ $ordemServico->descricao_servico }}</p>
                <p><strong>Orçamento (R$):</strong> {{ number_format($ordemServico->orcamento, 2, ',', '.') }}</p>
                <p><strong>Custos (R$):</strong> {{ number_format($ordemServico->custos, 2, ',', '.') }}</p>
                <p><strong>Status:</strong> {{ ucfirst($ordemServico->status) }}</p>
                <p><strong>Status do Orçamento:</strong> {{ ucfirst($ordemServico->aprovado_reprovado) }}</p>
                <p><strong>Data da Assinatura:</strong> {{ $ordemServico->data_assinatura }}</p>
                <p><strong>Hora da Assinatura:</strong> {{ $ordemServico->hora_assinatura }}</p>
                <p><strong>Observações:</strong> {{ $ordemServico->observacoes }}</p>
                
                @if($ordemServico->tipo_pagamento)
                    <hr>
                    <h6 class="text-primary">Informações de Pagamento</h6>
                    <p><strong>Forma de Pagamento:</strong> {{ ucfirst(str_replace('_', ' ', $ordemServico->tipo_pagamento)) }}</p>
                    @if($ordemServico->tipo_pagamento === 'boleto')
                        <p><strong>Parcelas:</strong> {{ $ordemServico->parcelas }}x</p>
                        @if($ordemServico->juros_percentual > 0)
                            <p><strong>Juros:</strong> {{ number_format($ordemServico->juros_percentual, 2, ',', '.') }}%</p>
                        @endif
                        <p><strong>Melhor dia de vencimento:</strong> {{ $ordemServico->melhor_dia_vencimento }}</p>
                        
                        @if($ordemServico->parcelas > 1)
                            <div class="mt-3">
                                <h6>Parcelas Geradas:</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Parcela</th>
                                                <th>Valor</th>
                                                <th>Vencimento</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($ordemServico->parcelas as $parcela)
                                                <tr>
                                                    <td>{{ $parcela->numero_parcela }}ª</td>
                                                    <td>R$ {{ number_format($parcela->valor_parcela, 2, ',', '.') }}</td>
                                                    <td>{{ \Carbon\Carbon::parse($parcela->data_vencimento)->format('d/m/Y') }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $parcela->status === 'pago' ? 'success' : ($parcela->status === 'atrasado' ? 'danger' : 'warning') }}">
                                                            {{ ucfirst($parcela->status) }}
                                                        </span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    @endif
                @endif
            </div>
        </div>

        <a href="{{ route('ordens.index') }}" class="btn btn-secondary">Voltar</a>
    </div>
@endsection 