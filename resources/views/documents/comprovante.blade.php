<!DOCTYPE html>
<html>
<head>
    <title>Comprovante de Compra #{{ $venda->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            font-size: 10pt;
        }
        .container {
            width: 100%;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 20pt;
            color: #333;
        }
        .header p {
            margin: 5px 0;
            font-size: 10pt;
            color: #666;
        }
        .details {
            margin-bottom: 20px;
            line-height: 1.6;
        }
        .details strong {
            color: #333;
        }
        .table-items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .table-items th, .table-items td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .table-items th {
            background-color: #f2f2f2;
            color: #333;
        }
        .total-section {
            text-align: right;
            margin-top: 20px;
        }
        .total-section p {
            font-size: 12pt;
            margin: 5px 0;
        }
        .total-section .grand-total {
            font-weight: bold;
            font-size: 14pt;
            color: #000;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        .footer {
            text-align: center;
            margin-top: 50px;
            padding-top: 10px;
            border-top: 2px solid #333;
            font-size: 9pt;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ $empresa_nome_fantasia }}</h1>
            <p>{{ $empresa_endereco }} | Tel: {{ $empresa_telefone }}</p>
        </div>

        <h2 style="text-align: center; color: #000;">COMPROVANTE DE COMPRA</h2>
        <p style="text-align: center; font-size: 10pt; color: #666;">Este é um comprovante de compra não fiscal.</p>

        <div class="details">
            <p><strong>Venda Nº:</strong> {{ $venda->numero_venda }}</p>
            <p><strong>Data:</strong> {{ $data_atual }}</p>
            <p><strong>Vendedor:</strong> {{ $venda->user->name ?? $venda->user->nome ?? 'Não informado' }}</p>
            @if($venda->cliente)
                <p><strong>Cliente:</strong> {{ $venda->cliente->nome }} ({{ $venda->cliente->cpf_cnpj }})</p>
                <p><strong>Endereço Cliente:</strong> {{ $venda->cliente->endereco }}, {{ $venda->cliente->numero }} - {{ $venda->cliente->cidade }}, {{ $venda->cliente->estado }}</p>
            @else
                <p><strong>Cliente:</strong> Não informado</p>
            @endif
        </div>

        <table class="table-items">
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Qtd</th>
                    <th>Preço Unit.</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($venda->itens as $item)
                <tr>
                    <td>{{ $item->produto->nome }}</td>
                    <td>{{ $item->quantidade }}</td>
                    <td>R$ {{ number_format($item->preco_unitario, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($item->subtotal, 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @php
            $subtotal = $venda->itens->sum('subtotal');
            $descontoPercentual = $venda->desconto_percentual ?? 0;
            $descontoValor = $venda->desconto_valor ?? 0;
            $valorDescontoPercentual = $subtotal * ($descontoPercentual / 100);
            $jurosPercentual = $venda->juros_percentual ?? 0;
            $valorJuros = 0;
            if ($venda->tipo_pagamento === 'boleto' && $jurosPercentual > 0) {
                $valorJuros = ($subtotal - $valorDescontoPercentual - $descontoValor) * ($jurosPercentual / 100);
            }
        @endphp

        <div class="total-section">
            <p><strong>Subtotal:</strong> R$ {{ number_format($subtotal, 2, ',', '.') }}</p>
            @if($descontoPercentual > 0)
                <p style="color: #dc3545;"><strong>Desconto ({{ number_format($descontoPercentual, 2, ',', '.') }}%):</strong> - R$ {{ number_format($valorDescontoPercentual, 2, ',', '.') }}</p>
            @endif
            @if($descontoValor > 0)
                <p style="color: #dc3545;"><strong>Desconto (R$):</strong> - R$ {{ number_format($descontoValor, 2, ',', '.') }}</p>
            @endif
            @if($valorJuros > 0)
                <p style="color: #ffc107;"><strong>Juros ({{ number_format($jurosPercentual, 2, ',', '.') }}%):</strong> + R$ {{ number_format($valorJuros, 2, ',', '.') }}</p>
            @endif
            @if ($venda->tipo_pagamento === 'boleto' && $venda->parcelas > 1)
                <p><strong>Tipo de Pagamento:</strong> Boleto em {{ $venda->parcelas }}x</p>
                <p style="color: #007bff; font-weight: bold;"><strong>Valor por Parcela:</strong> {{ $venda->parcelas }}x de R$ {{ number_format($venda->valor_total / $venda->parcelas, 2, ',', '.') }}</p>
            @elseif($venda->tipo_pagamento === 'cartao_credito' && $venda->parcelas > 1)
                <p><strong>Tipo de Pagamento:</strong> Cartão de Crédito em {{ $venda->parcelas }}x</p>
                <p style="color: #007bff; font-weight: bold;"><strong>Valor por Parcela:</strong> {{ $venda->parcelas }}x de R$ {{ number_format($venda->valor_total / $venda->parcelas, 2, ',', '.') }}</p>
            @else
                <p><strong>Tipo de Pagamento:</strong> {{ ucfirst(str_replace('_', ' ', $venda->tipo_pagamento)) }}</p>
            @endif
            <p class="grand-total">Total Geral: R$ {{ number_format($venda->valor_total, 2, ',', '.') }}</p>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ $empresa_nome_fantasia }}. Todos os direitos reservados.</p>
            <p>{{ $empresa_endereco }} | Tel: {{ $empresa_telefone }}</p>
        </div>
    </div>
</body>
</html> 