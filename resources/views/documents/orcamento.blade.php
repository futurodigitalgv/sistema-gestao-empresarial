<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Orçamento {{ $ordemServico?->id ? 'O.S. #'.$ordemServico->id : ($venda?->id ? 'Venda #'.$venda->id : '') }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 1.8cm;
        }
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #fff;
            color: #222;
            margin: 0;
            padding: 0;
            font-size: 11pt;
        }
        .container {
            background: #fff;
            max-width: 800px;
            width: 100%;
            min-height: 500px;
            padding: 32px 40px 24px 40px;
            box-sizing: border-box;
            margin: 0 auto;
        }
        .header {
            padding-bottom: 8px;
            margin-bottom: 16px;
        }
        .logo {
            height: 70px;
            width: auto;
            max-width: 180px;
        }
        .header-info {
            text-align: right;
            flex-shrink: 0;
        }
        .company-title {
            font-size: 18pt;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 5px;
        }
        .document-title {
            font-size: 20pt;
            font-weight: 700;
            color: #444;
        }
        .os-details {
            font-size: 10pt;
            color: #555;
            margin-top: 5px;
        }
        .section {
            margin-bottom: 20px;
        }
        .section-title {
            font-size: 12pt;
            font-weight: 600;
            color: #007bff;
            margin-bottom: 6px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 4px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11pt;
        }
        .info-table td {
            padding: 4px 0;
        }
        .info-table td:first-child {
            width: 100px;
        }
        .value-box {
            background: #e9f7ef;
            border: 1.5px solid #28a745;
            border-radius: 6px;
            padding: 12px 20px;
            font-size: 16pt;
            font-weight: bold;
            color: #218838;
            text-align: center;
            margin: 15px 0;
            letter-spacing: 1px;
        }
        .observacoes {
            background: #f7f7f7;
            border-left: 3px solid #007bff;
            padding: 10px 14px;
            font-size: 10.5pt;
            color: #444;
            margin-top: 8px;
        }
        .assinatura {
            margin-top: 40px;
            text-align: center;
        }
        .assinatura-line {
            border-bottom: 1.5px solid #333;
            width: 280px;
            margin: 0 auto;
            margin-bottom: 5px;
        }
        .footer {
            text-align: center;
            font-size: 9.5pt;
            color: #777;
            margin-top: 30px;
            width: 100%;
            position: fixed;
            bottom: 20px;
            left: 0;
        }
        .warning {
            color: #d9534f;
            font-weight: 600;
            font-size: 11pt;
            margin-top: 20px;
            text-align: center;
        }
        table.items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table.items-table th, table.items-table td {
            border: 1px solid #ccc;
            padding: 6px 8px;
            text-align: center;
        }
        table.items-table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        table.items-table td:first-child {
            text-align: left;
        }
    </style>
</head>
<body>
@php
    $credencial = $credencial ?? null;
    $ordemServico = $ordemServico ?? null;
    $venda = $venda ?? null;
@endphp
    <div class="container">
        <div class="header">
            <div style="display: table; width: 100%; border-bottom: 2px solid #007bff; padding-bottom: 10px;">
                <div style="display: table-cell; width: 180px; vertical-align: top;">
                     @if(Storage::exists('public/logo/logo_4.jpg'))
                        <img src="{{ storage_path('app/public/logo/logo_4.jpg') }}" alt="Logo" class="logo">
                    @endif
                </div>
                <div style="display: table-cell; vertical-align: middle; text-align: center; padding-right: 180px;">
                    <div style="font-size: 18pt; font-weight: bold; color: #007bff; letter-spacing: 1px;">
                        {{ $credencial?->nome_fantasia ?? $credencial?->razao_social ?? config('app.name', 'Sistema de Gestão') }}
                    </div>
                    <div style="font-size: 20pt; font-weight: 700; color: #444; letter-spacing: 0.5px; margin-top: 5px;">
                        @if($ordemServico)
                            Orçamento de Ordem de Serviço
                        @else
                            Orçamento
                        @endif
                    </div>
                </div>
            </div>
            <div class="sub-header" style="text-align: right; margin-top: 8px;">
                @if($ordemServico)
                    <div>O.S. Nº: <b>{{ $ordemServico->id }}</b></div>
                    <div>Data: {{ $ordemServico->created_at?->format('d/m/Y') }}</div>
                @elseif($venda)
                    <div>Orçamento Nº: <b>{{ $venda->numero_orcamento ?? $venda->id }}</b></div>
                    <div>Data: {{ $venda->created_at?->format('d/m/Y') }}</div>
                @endif
            </div>
        </div>

        @php
            $cliente = $ordemServico?->cliente ?? $venda?->cliente ?? null;
        @endphp

        @if($cliente)
        <div class="section">
            <div class="section-title">Cliente</div>
            <table class="info-table">
                <tr>
                    <td><b>Nome:</b></td>
                    <td>{{ $cliente->nome ?? 'Não informado' }}</td>
                </tr>
                <tr>
                    <td><b>CPF/CNPJ:</b></td>
                    <td>{{ $cliente->cpf_cnpj ?? '-' }}</td>
                </tr>
                <tr>
                    <td><b>Endereço:</b></td>
                    @php
                        $endereco = $cliente->endereco ?? '';
                        if ($cliente->numero) $endereco .= ', ' . $cliente->numero;
                        if ($cliente->cidade) $endereco .= ' - ' . $cliente->cidade;
                        if ($cliente->estado) $endereco .= ', ' . $cliente->estado;
                    @endphp
                    <td>{{ $endereco ?: 'Não informado' }}</td>
                </tr>
            </table>
        </div>
        @endif

        @if($ordemServico)
        <div class="section">
            <div class="section-title">Serviço</div>
            <table class="info-table">
                <tr>
                    <td><b>Descrição:</b></td>
                    <td>{{ $ordemServico->descricao_servico }}</td>
                </tr>
            </table>
        </div>
        @endif

        @if($ordemServico?->observacoes || $venda?->observacoes)
        <div class="section">
            <div class="section-title">Observações</div>
            <div class="observacoes">{{ $ordemServico?->observacoes ?? $venda?->observacoes }}</div>
        </div>
        @endif

        @if($venda)
        <div class="section">
            <div class="section-title">Itens do Orçamento</div>
            <table class="info-table" border="1" style="margin-bottom: 10px; text-align: center; width: 100%;">
                <thead>
                    <tr>
                        <th style="text-align: left; padding: 5px;">Produto/Serviço</th>
                        <th style="padding: 5px;">Qtd</th>
                        <th style="padding: 5px;">Valor Unitário</th>
                        <th style="padding: 5px;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($venda->itens as $item)
                        <tr>
                            <td style="text-align: left; padding: 5px;">{{ $item->produto->nome ?? '-' }}</td>
                            <td style="padding: 5px;">{{ $item->quantidade }}</td>
                            <td style="padding: 5px;">R$ {{ number_format($item->preco_unitario, 2, ',', '.') }}</td>
                            <td style="padding: 5px;">R$ {{ number_format($item->subtotal, 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            @php
                $subtotal = $venda->itens->sum('subtotal');
                $descontoPercentual = $venda->desconto_percentual ?? 0;
                $descontoValor = $venda->desconto_valor ?? 0;
                $valorDescontoPercentual = $subtotal * ($descontoPercentual / 100);
                $totalComDescontos = $subtotal - $valorDescontoPercentual - $descontoValor;
                $jurosPercentual = $venda->juros_percentual ?? 0;
                $valorJuros = 0;
                if ($venda->tipo_pagamento === 'boleto' && $jurosPercentual > 0) {
                    $valorJuros = ($subtotal - $valorDescontoPercentual - $descontoValor) * ($jurosPercentual / 100);
                }
            @endphp
            
            <div style="margin: 15px 0; padding: 10px; background: #f8f9fa; border-radius: 5px;">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 5px; text-align: right; font-weight: bold;">Subtotal:</td>
                        <td style="padding: 5px; text-align: right;">R$ {{ number_format($subtotal, 2, ',', '.') }}</td>
                    </tr>
                    @if($descontoPercentual > 0)
                    <tr>
                        <td style="padding: 5px; text-align: right; color: #dc3545; font-weight: bold;">Desconto ({{ $descontoPercentual }}%):</td>
                        <td style="padding: 5px; text-align: right; color: #dc3545;">- R$ {{ number_format($valorDescontoPercentual, 2, ',', '.') }}</td>
                    </tr>
                    @endif
                    @if($descontoValor > 0)
                    <tr>
                        <td style="padding: 5px; text-align: right; color: #dc3545; font-weight: bold;">Desconto (R$):</td>
                        <td style="padding: 5px; text-align: right; color: #dc3545;">- R$ {{ number_format($descontoValor, 2, ',', '.') }}</td>
                    </tr>
                    @endif
                    @if($valorJuros > 0)
                    <tr>
                        <td style="padding: 5px; text-align: right; color: #ffc107; font-weight: bold;">Juros ({{ number_format($jurosPercentual, 2, ',', '.') }}%):</td>
                        <td style="padding: 5px; text-align: right; color: #ffc107;">+ R$ {{ number_format($valorJuros, 2, ',', '.') }}</td>
                    </tr>
                    @endif
                                         @if ($venda->tipo_pagamento === 'boleto' && $venda->parcelas > 1)
                     <tr>
                         <td style="padding: 5px; text-align: right; font-weight: bold;">Tipo de Pagamento:</td>
                         <td style="padding: 5px; text-align: right;">Boleto em {{ $venda->parcelas }}x</td>
                     </tr>
                     <tr>
                         <td style="padding: 5px; text-align: right; font-weight: bold;">Valor por Parcela:</td>
                         <td style="padding: 5px; text-align: right; color: #007bff; font-weight: bold;">{{ $venda->parcelas }}x de R$ {{ number_format($venda->valor_total / $venda->parcelas, 2, ',', '.') }}</td>
                     </tr>
                     @elseif($venda->tipo_pagamento === 'cartao_credito' && $venda->parcelas > 1)
                     <tr>
                         <td style="padding: 5px; text-align: right; font-weight: bold;">Tipo de Pagamento:</td>
                         <td style="padding: 5px; text-align: right;">Cartão de Crédito em {{ $venda->parcelas }}x</td>
                     </tr>
                     <tr>
                         <td style="padding: 5px; text-align: right; font-weight: bold;">Valor por Parcela:</td>
                         <td style="padding: 5px; text-align: right; color: #007bff; font-weight: bold;">{{ $venda->parcelas }}x de R$ {{ number_format($venda->valor_total / $venda->parcelas, 2, ',', '.') }}</td>
                     </tr>
                     @else
                     <tr>
                         <td style="padding: 5px; text-align: right; font-weight: bold;">Tipo de Pagamento:</td>
                         <td style="padding: 5px; text-align: right;">{{ ucfirst(str_replace('_', ' ', $venda->tipo_pagamento)) }}</td>
                     </tr>
                     @endif
                </table>
            </div>
            
            <div class="value-box">Total: R$ {{ number_format($venda->valor_total, 2, ',', '.') }}</div>
        </div>
        @elseif($ordemServico)
        <div class="section">
            <div class="section-title">Orçamento</div>
            <div class="value-box">R$ {{ number_format($ordemServico->orcamento, 2, ',', '.') }}</div>
        </div>
        @endif

        <div class="warning">
            @if($ordemServico)
                Este orçamento tem validade até: {{ $ordemServico->validade_orcamento ? \Carbon\Carbon::parse($ordemServico->validade_orcamento)->format('d/m/Y') : '-' }}<br>
                O cliente está ciente da situação do aparelho e do valor do orçamento, sabendo que é uma avaliação inicial e pode ser alterado.
            @elseif($venda)
                Este orçamento tem validade até: {{ $venda->data_validade_orcamento ? \Carbon\Carbon::parse($venda->data_validade_orcamento)->format('d/m/Y') : \Carbon\Carbon::now()->addDay()->format('d/m/Y') }}<br>
                O cliente está ciente da situação e do valor do orçamento, sabendo que é uma avaliação inicial e pode ser alterado.
            @endif
        </div>

        <div class="assinatura">
            <div style="display: inline-block;">
                <div style="border-bottom: 1.5px solid #333; width: 280px; height: 36px;"></div>
                <div style="text-align: center;">Assinatura do Cliente</div>
            </div>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} {{ $credencial?->nome_fantasia ?? $credencial?->razao_social ?? config('app.name', 'Sistema de Gestão') }}
            @if($credencial?->logradouro)
                <br>
                {{ $credencial?->logradouro ?? '' }}{{ $credencial?->numero ? ', '.$credencial?->numero : '' }}{{ $credencial?->bairro ? ' - '.$credencial?->bairro : '' }}{{ $credencial?->municipio ? ' - '.$credencial?->municipio : '' }}{{ $credencial?->uf ? '/'.$credencial?->uf : '' }}
            @endif
            @if($credencial?->telefone)
                <br>
                {{ $credencial?->telefone ?? '' }}
            @endif
        </div>
    </div>
</body>
</html> 