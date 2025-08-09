<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DANFE - NFe #{{ $venda->numero_venda }}</title>
    <style>
        @page {
            margin: 1cm;
            size: A4;
        }
        
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            font-size: 10px;
            line-height: 1.2;
            color: #000;
        }
        
        .danfe-header {
            text-align: center;
            border: 2px solid #000;
            padding: 10px;
            margin-bottom: 15px;
            background-color: #f0f0f0;
        }
        
        .danfe-title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .danfe-subtitle {
            font-size: 12px;
            margin-bottom: 5px;
        }
        
        .chave-acesso {
            font-family: monospace;
            font-size: 12px;
            font-weight: bold;
            background-color: #fff;
            border: 1px solid #000;
            padding: 5px;
            margin: 5px 0;
        }
        
        .section {
            margin-bottom: 15px;
            border: 1px solid #000;
        }
        
        .section-title {
            font-weight: bold;
            font-size: 11px;
            background-color: #e0e0e0;
            padding: 3px 5px;
            border-bottom: 1px solid #000;
        }
        
        .row {
            display: flex;
            margin-bottom: 3px;
            padding: 2px 5px;
        }
        
        .col {
            flex: 1;
            padding-right: 10px;
        }
        
        .col-2 {
            flex: 2;
        }
        
        .col-3 {
            flex: 3;
        }
        
        .label {
            font-weight: bold;
            font-size: 9px;
        }
        
        .value {
            font-size: 9px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 8px;
        }
        
        th, td {
            border: 1px solid #000;
            padding: 3px;
            text-align: left;
        }
        
        th {
            background-color: #e0e0e0;
            font-weight: bold;
        }
        
        .totals {
            margin-top: 10px;
        }
        
        .total-row {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            margin-bottom: 5px;
        }
        
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 8px;
            border-top: 1px solid #000;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="danfe-header">
        <div class="danfe-title">DANFE - Documento Auxiliar da Nota Fiscal Eletrônica</div>
        <div class="danfe-subtitle">NFe #{{ $venda->numero_venda }}</div>
        @if($nfeData && isset($nfeData['chave']))
            <div class="chave-acesso">Chave de Acesso: {{ $nfeData['chave'] }}</div>
        @endif
    </div>

    <div class="section">
        <div class="section-title">DADOS DO EMITENTE</div>
        <div class="row">
            <div class="col">
                <span class="label">Razão Social:</span>
                <span class="value">{{ $credencial->razao_social }}</span>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <span class="label">CNPJ:</span>
                <span class="value">{{ $credencial->cnpj }}</span>
            </div>
            <div class="col">
                <span class="label">Inscrição Estadual:</span>
                <span class="value">{{ $credencial->inscricao_estadual }}</span>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <span class="label">Endereço:</span>
                <span class="value">{{ $credencial->logradouro }}, {{ $credencial->numero }} - {{ $credencial->bairro }}</span>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <span class="label">Município:</span>
                <span class="value">{{ $credencial->municipio }}/{{ $credencial->uf }}</span>
            </div>
            <div class="col">
                <span class="label">CEP:</span>
                <span class="value">{{ $credencial->cep }}</span>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">DADOS DO DESTINATÁRIO</div>
        <div class="row">
            <div class="col">
                <span class="label">Nome:</span>
                <span class="value">{{ $cliente->nome }}</span>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <span class="label">CPF/CNPJ:</span>
                <span class="value">{{ $cliente->cpf_cnpj }}</span>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <span class="label">Endereço:</span>
                <span class="value">{{ $cliente->logradouro }}, {{ $cliente->numero }} - {{ $cliente->bairro }}</span>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <span class="label">Município:</span>
                <span class="value">{{ $cliente->municipio }}/{{ $cliente->uf }}</span>
            </div>
            <div class="col">
                <span class="label">CEP:</span>
                <span class="value">{{ $cliente->cep }}</span>
            </div>
        </div>
    </div>

    <div class="section">
        <div class="section-title">ITENS DA NOTA FISCAL</div>
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Descrição</th>
                    <th>Qtd</th>
                    <th>Valor Unit.</th>
                    <th>Valor Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($itens as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->produto->nome ?? 'Produto' }}</td>
                    <td>{{ $item->quantidade }}</td>
                    <td>R$ {{ number_format($item->preco_unitario, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($item->subtotal, 2, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="totals">
        <div class="total-row">
            <span>Valor Total da Nota:</span>
            <span>R$ {{ number_format($venda->total, 2, ',', '.') }}</span>
        </div>
    </div>

    @if($nfeData && isset($nfeData['protocolo']))
    <div class="section">
        <div class="section-title">PROTOCOLO DE AUTORIZAÇÃO</div>
        <div class="row">
            <div class="col">
                <span class="label">Protocolo:</span>
                <span class="value">{{ $nfeData['protocolo'] }}</span>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <span class="label">Data/Hora:</span>
                <span class="value">{{ $nfeData['protocolo_data'] ?? '' }}</span>
            </div>
        </div>
        <div class="row">
            <div class="col">
                <span class="label">Status:</span>
                <span class="value">{{ $nfeData['protocolo_status'] ?? '' }}</span>
            </div>
        </div>
    </div>
    @endif

    <div class="footer">
        <p>Documento gerado em {{ now()->format('d/m/Y H:i:s') }}</p>
        <p>Este é um documento auxiliar da Nota Fiscal Eletrônica</p>
    </div>
</body>
</html> 