@extends('layouts.painel')

@section('content')
<div class="container">
    <h1 class="mb-4">Relatórios</h1>
    <div class="row g-4">
        <div class="col-12 col-md-6 col-lg-4">
            <a href="{{ route('relatorios.vendas') }}" class="relatorio-card bg-gradient-primary">
                <div class="relatorio-card-body">
                    <i class="fas fa-shopping-cart relatorio-icon"></i>
                    <span>Relatório de Vendas</span>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <a href="{{ route('relatorios.porCliente') }}" class="relatorio-card bg-gradient-primary">
                <div class="relatorio-card-body">
                    <i class="fas fa-user relatorio-icon"></i>
                    <span>Relatório por Cliente</span>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <a href="{{ route('relatorios.balancoFinanceiro') }}" class="relatorio-card bg-gradient-primary">
                <div class="relatorio-card-body">
                    <i class="fas fa-chart-line relatorio-icon"></i>
                    <span>Balanço Financeiro</span>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <a href="{{ route('relatorios.produtos') }}" class="relatorio-card bg-gradient-primary">
                <div class="relatorio-card-body">
                    <i class="fas fa-box-open relatorio-icon"></i>
                    <span>Relatório de Produtos</span>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <a href="{{ route('relatorios.produtosAbaixoMinimo') }}" class="relatorio-card bg-gradient-danger">
                <div class="relatorio-card-body">
                    <i class="fas fa-exclamation-triangle relatorio-icon"></i>
                    <span>Produtos Abaixo do Mínimo</span>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <a href="{{ route('relatorios.produtosMaiorSaida') }}" class="relatorio-card bg-gradient-success">
                <div class="relatorio-card-body">
                    <i class="fas fa-arrow-up relatorio-icon"></i>
                    <span>Produtos com Maior Saída</span>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <a href="{{ route('relatorios.produtosParados') }}" class="relatorio-card bg-gradient-warning">
                <div class="relatorio-card-body">
                    <i class="fas fa-pause-circle relatorio-icon"></i>
                    <span>Produtos Parados</span>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <a href="{{ route('relatorios.clientesFrequentes') }}" class="relatorio-card bg-gradient-info">
                <div class="relatorio-card-body">
                    <i class="fas fa-users relatorio-icon"></i>
                    <span>Clientes Mais Frequentes</span>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <a href="{{ route('relatorios.contasReceber') }}" class="relatorio-card bg-gradient-warning">
                <div class="relatorio-card-body">
                    <i class="fas fa-money-bill-wave relatorio-icon"></i>
                    <span>Contas a Receber</span>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-6 col-lg-4">
            <a href="{{ route('relatorios.comissao') }}" class="relatorio-card bg-gradient-warning">
                <div class="relatorio-card-body">
                    <i class="fas fa-percentage relatorio-icon"></i>
                    <span>Relatório de Comissão</span>
                </div>
            </a>
        </div>
        <!-- Adicione outros cards de relatórios aqui futuramente -->
    </div>
</div>
<style>
    .relatorio-card {
        display: block;
        background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
        border-radius: 16px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.07);
        transition: background 0.2s, box-shadow 0.2s, transform 0.2s;
        text-decoration: none;
        padding: 12px 0;
        min-height: 120px;
    }
    .relatorio-card:hover {
        background: linear-gradient(135deg, #a5b4fc 0%, #818cf8 100%);
        box-shadow: 0 4px 16px rgba(0,0,0,0.12);
        transform: translateY(-2px) scale(1.03);
    }
    .relatorio-card-body {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 90px;
        padding: 12px 0;
    }
    .relatorio-icon {
        font-size: 2.1rem;
        color: #6366f1;
        margin-bottom: 8px;
    }
    .relatorio-card span {
        font-size: 1.1rem;
        font-weight: 600;
        color: #3730a3;
        letter-spacing: 0.5px;
    }
</style>
@endsection 