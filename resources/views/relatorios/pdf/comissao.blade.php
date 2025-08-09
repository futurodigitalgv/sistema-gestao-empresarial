@php
    $credencial = Auth::user()->credencial;
@endphp
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Comissão</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f7f7; }
        .container { background: #fff; border-radius: 8px; padding: 32px; margin: 24px auto; width: 95%; max-width: 900px; border: 1px solid #e0e0e0; }
        .header { text-align: center; margin-bottom: 24px; }
        .header h2 { margin: 0; font-size: 2.1em; }
        .header small { color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        th, td { border: 1px solid #e0e0e0; padding: 8px 10px; text-align: left; }
        th { background: #f0f0f0; }
        .footer { margin-top: 32px; text-align: right; color: #888; font-size: 0.95em; }
        .usuario { background: #0ea5e9; color: #fff; font-weight: bold; }
        .total { background: #e0f7fa; font-weight: bold; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>{{ $credencial->nome_fantasia ?? 'Empresa' }}</h2>
        <small>{{ $credencial->endereco ?? '' }} | {{ $credencial->telefone ?? '' }}</small>
        <h3 style="margin-top:18px;">Relatório de Comissão</h3>
        @if($data_inicial || $data_final)
            <div style="margin-top:8px; color:#555;">
                Período:
                @if($data_inicial) {{ \Carbon\Carbon::parse($data_inicial)->format('d/m/Y') }} @endif
                até
                @if($data_final) {{ \Carbon\Carbon::parse($data_final)->format('d/m/Y') }} @endif
            </div>
        @endif
    </div>
    @foreach($relatorio as $usuario)
        <table>
            <thead>
                <tr class="usuario">
                    <td colspan="5">Usuário: {{ $usuario['usuario']->name ?? $usuario['usuario']->nome }}</td>
                </tr>
                <tr>
                    <th>Produto</th>
                    <th>Quantidade</th>
                    <th>Subtotal</th>
                    <th>Comissão (%)</th>
                    <th>Comissão (R$)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usuario['produtos'] as $produto)
                    <tr>
                        <td>{{ $produto['nome'] }}</td>
                        <td>{{ $produto['quantidade'] }}</td>
                        <td>R$ {{ number_format($produto['subtotal'], 2, ',', '.') }}</td>
                        <td>{{ $produto['comissao_percentual'] }}%</td>
                        <td>R$ {{ number_format($produto['comissao'], 2, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="total">
                    <td colspan="2">Total de Vendas</td>
                    <td>R$ {{ number_format($usuario['total_vendas'], 2, ',', '.') }}</td>
                    <td>Total Comissão</td>
                    <td>R$ {{ number_format($usuario['total_comissao'], 2, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>
    @endforeach
    <div class="footer">
        Gerado em {{ now()->format('d/m/Y H:i') }}
    </div>
</div>
</body>
</html> 