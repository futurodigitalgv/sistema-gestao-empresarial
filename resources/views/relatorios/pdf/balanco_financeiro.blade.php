@php
    $credencial = Auth::user()->credencial;
@endphp
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Balanço Financeiro</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f7f7; }
        .container { background: #fff; border-radius: 8px; padding: 32px; margin: 24px auto; width: 90%; max-width: 700px; border: 1px solid #e0e0e0; }
        .header { text-align: center; margin-bottom: 24px; }
        .header h2 { margin: 0; font-size: 2.1em; }
        .header small { color: #666; }
        .blocos { display: flex; flex-wrap: wrap; gap: 18px; margin-bottom: 32px; }
        .bloco { flex: 1; min-width: 200px; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 18px 14px; margin-bottom: 12px; }
        .bloco .titulo { font-size: 1.08em; font-weight: bold; margin-bottom: 8px; color: #222; letter-spacing: 0.5px; }
        .valor { font-size: 1.15em; font-weight: bold; margin-bottom: 2px; }
        .bruto { color: #1d4ed8; }
        .despesa { color: #dc2626; }
        .lucro { color: #059669; }
        .bloco-total { background: #f1f5f9; border: 1.5px solid #38bdf8; }
        .footer { margin-top: 32px; text-align: right; color: #888; font-size: 0.95em; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>{{ $credencial->nome_fantasia ?? 'Empresa' }}</h2>
        <small>{{ $credencial->endereco ?? '' }} | {{ $credencial->telefone ?? '' }}</small>
        <h3 style="margin-top:18px;">Balanço Financeiro</h3>
        @if($data_inicial || $data_final)
            <div style="margin-top:8px; color:#555;">
                Período:
                @if($data_inicial) {{ \Carbon\Carbon::parse($data_inicial)->format('d/m/Y') }} @endif
                até
                @if($data_final) {{ \Carbon\Carbon::parse($data_final)->format('d/m/Y') }} @endif
            </div>
        @endif
    </div>
    <div class="blocos">
        <div class="bloco">
            <div class="titulo">Vendas</div>
            <div class="valor bruto">Bruto: R$ {{ number_format($brutoVendas, 2, ',', '.') }}</div>
            <div class="valor despesa">Despesas: R$ {{ number_format($despesaVendas, 2, ',', '.') }}</div>
            <div class="valor lucro">Lucro: R$ {{ number_format($lucroVendas, 2, ',', '.') }}</div>
        </div>
        <div class="bloco">
            <div class="titulo">Ordens de Serviço</div>
            <div class="valor bruto">Bruto: R$ {{ number_format($brutoOS, 2, ',', '.') }}</div>
            <div class="valor despesa">Despesas: R$ {{ number_format($despesaOS, 2, ',', '.') }}</div>
            <div class="valor lucro">Lucro: R$ {{ number_format($lucroOS, 2, ',', '.') }}</div>
        </div>
        <div class="bloco bloco-total" style="flex-basis:100%;">
            <div class="titulo">Total Geral</div>
            <div class="valor bruto">Bruto: R$ {{ number_format($brutoTotal, 2, ',', '.') }}</div>
            <div class="valor despesa">Despesas: R$ {{ number_format($despesaTotal, 2, ',', '.') }}</div>
            <div class="valor lucro">Lucro: R$ {{ number_format($lucroTotal, 2, ',', '.') }}</div>
        </div>
    </div>
    <div class="footer">
        Gerado em {{ now()->format('d/m/Y H:i') }}
    </div>
</div>
</body>
</html> 