@php
    $credencial = Auth::user()->credencial;
@endphp
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Vendas</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f7f7; }
        .container { background: #fff; box-shadow: 0 4px 16px rgba(0,0,0,0.12); border-radius: 8px; padding: 32px; margin: 24px auto; width: 90%; max-width: 900px; }
        .header { text-align: center; margin-bottom: 24px; }
        .header h2 { margin: 0; font-size: 2.1em; }
        .header small { color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        th, td { border: 1px solid #e0e0e0; padding: 8px 10px; text-align: left; }
        th { background: #f0f0f0; }
        .total { font-weight: bold; background: #e3f7e3; }
        .footer { margin-top: 32px; text-align: right; color: #888; font-size: 0.95em; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>{{ $credencial->nome_fantasia ?? 'Empresa' }}</h2>
        <small>{{ $credencial->endereco ?? '' }} | {{ $credencial->telefone ?? '' }}</small>
        <h3 style="margin-top:18px;">Relatório de Vendas</h3>
        @if($data_inicial || $data_final)
            <div style="margin-top:8px; color:#555;">
                Período:
                @if($data_inicial) {{ \Carbon\Carbon::parse($data_inicial)->format('d/m/Y') }} @endif
                até
                @if($data_final) {{ \Carbon\Carbon::parse($data_final)->format('d/m/Y') }} @endif
            </div>
        @endif
    </div>
    <table>
        <thead>
            <tr>
                <th>Data</th>
                <th>Cliente</th>
                <th>Produtos</th>
                <th>Usuário</th>
                <th style="text-align:right">Total</th>
            </tr>
        </thead>
        <tbody>
        @php $totalGeral = 0; @endphp
        @foreach($vendas as $venda)
            @php $total = $venda->itens->sum('subtotal'); $totalGeral += $total; @endphp
            <tr>
                <td>{{ $venda->created_at->format('d/m/Y') }}</td>
                <td>{{ $venda->cliente->nome ?? '-' }}</td>
                <td>
                    @foreach($venda->itens as $item)
                        {{ $item->produto->nome ?? '-' }} ({{ $item->quantidade }})<br>
                    @endforeach
                </td>
                <td>{{ $venda->user->name ?? $venda->user->nome ?? '-' }}</td>
                <td style="text-align:right">R$ {{ number_format($total, 2, ',', '.') }}</td>
            </tr>
        @endforeach
        <tr class="total">
            <td colspan="4" style="text-align:right">Total Geral</td>
            <td style="text-align:right">R$ {{ number_format($totalGeral, 2, ',', '.') }}</td>
        </tr>
        </tbody>
    </table>
    <div class="footer">
        Gerado em {{ now()->format('d/m/Y H:i') }}
    </div>
</div>
</body>
</html> 