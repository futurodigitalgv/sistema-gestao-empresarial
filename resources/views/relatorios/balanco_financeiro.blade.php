@extends('layouts.painel')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex align-items-center">
            <a href="{{ route('relatorios.index') }}" class="btn btn-secondary me-3">
                <i class="fas fa-arrow-left"></i> Voltar aos Relatórios
            </a>
            <h2 class="mb-0">Balanço Financeiro</h2>
        </div>
        <a href="{{ route('relatorios.balancoFinanceiro.pdf', ['data_inicial' => $data_inicial, 'data_final' => $data_final]) }}" target="_blank" class="btn btn-outline-dark shadow-sm">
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
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card shadow border-0">
                <div class="card-header bg-primary text-white text-center fw-bold">Vendas</div>
                <div class="card-body text-center">
                    <div class="mb-2">Bruto: <span class="fw-bold">R$ {{ number_format($brutoVendas, 2, ',', '.') }}</span></div>
                    <div class="mb-2">Despesas: <span class="fw-bold text-danger">R$ {{ number_format($despesaVendas, 2, ',', '.') }}</span></div>
                    <div>Lucro: <span class="fw-bold text-success">R$ {{ number_format($lucroVendas, 2, ',', '.') }}</span></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow border-0">
                <div class="card-header bg-success text-white text-center fw-bold">Ordens de Serviço</div>
                <div class="card-body text-center">
                    <div class="mb-2">Bruto: <span class="fw-bold">R$ {{ number_format($brutoOS, 2, ',', '.') }}</span></div>
                    <div class="mb-2">Despesas: <span class="fw-bold text-danger">R$ {{ number_format($despesaOS, 2, ',', '.') }}</span></div>
                    <div>Lucro: <span class="fw-bold text-success">R$ {{ number_format($lucroOS, 2, ',', '.') }}</span></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow border-0 border-2 border-info">
                <div class="card-header bg-info text-white text-center fw-bold">Total Geral</div>
                <div class="card-body text-center">
                    <div class="mb-2">Bruto: <span class="fw-bold">R$ {{ number_format($brutoTotal, 2, ',', '.') }}</span></div>
                    <div class="mb-2">Despesas: <span class="fw-bold text-danger">R$ {{ number_format($despesaTotal, 2, ',', '.') }}</span></div>
                    <div>Lucro: <span class="fw-bold text-success fs-5">R$ {{ number_format($lucroTotal, 2, ',', '.') }}</span></div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
.card-header { font-size: 1.15em; letter-spacing: 0.5px; }
.card { border-radius: 14px; }
</style>
@endsection 