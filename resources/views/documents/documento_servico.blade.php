<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documento de Serviço - OS #{{ $ordemServico->id }}</title>
    <style>
        @page {
            size: A4;
            margin: 2cm;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.3;
            color: #333;
            background: white;
            margin: 0;
            padding: 0;
        }
        
        .container {
            max-width: 100%;
            margin: 0 auto;
            padding: 0 1cm;
        }
        
        /* CABEÇALHO ELEGANTE */
        .header {
            text-align: center;
            border-bottom: 3px solid #007bff;
            padding-bottom: 15px;
            margin-top: 30px;
            margin-bottom: 20px;
        }
        
        .company-name {
            font-size: 20pt;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 8px;
        }
        
        .company-info {
            font-size: 10pt;
            color: #666;
            line-height: 1.4;
        }
        
        /* TÍTULO PRINCIPAL */
        .document-title {
            text-align: center;
            font-size: 18pt;
            font-weight: bold;
            margin: 20px 0;
            color: #333;
            text-transform: uppercase;
        }
        
        /* SEÇÕES VERTICAIS */
        .section {
            margin-bottom: 20px;
        }
        
        .section-title {
            font-size: 13pt;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 8px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 4px;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 6px;
            font-size: 11pt;
        }
        
        .info-label {
            font-weight: bold;
            width: 110px;
            min-width: 110px;
            color: #555;
        }
        
        .info-value {
            flex: 1;
        }
        
        /* DETALHES DO SERVIÇO */
        .service-details {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            border-left: 4px solid #007bff;
            margin: 20px 0;
            font-size: 12pt;
        }
        
        /* VALORES */
        .values-section {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            margin: 20px 0;
            font-size: 12pt;
        }
        
        /* VALOR TOTAL */
        .total-section {
            text-align: right;
            margin-top: 15px;
            padding: 12px 20px;
            background-color: #007bff;
            color: white;
            border-radius: 6px;
        }
        
        .total-value {
            font-size: 14pt;
            font-weight: bold;
        }
        
        /* ASSINATURAS */
        .signature-section {
            margin-top: 25px;
            display: flex;
            gap: 30px;
        }
        
        .signature-box {
            flex: 1;
            text-align: center;
            padding: 15px;
            border: 2px solid #ddd;
            border-radius: 6px;
            background-color: #fafafa;
        }
        
        .signature-line {
            border-top: 2px solid #333;
            margin-top: 30px;
            padding-top: 6px;
            font-size: 11pt;
            color: #666;
            font-weight: bold;
        }
        
        /* RODAPÉ */
        .footer {
            margin-top: 20px;
            padding-top: 12px;
            border-top: 2px solid #ddd;
            text-align: center;
            font-size: 9pt;
            color: #666;
            line-height: 1.4;
        }
        
        .footer-company {
            font-weight: bold;
            color: #007bff;
            margin-bottom: 6px;
            font-size: 10pt;
        }
        
        /* Impressão */
        @media print {
            body {
                font-size: 10pt;
                margin: 0;
                padding: 0;
            }
            
            .container {
                padding: 0 0.5cm;
            }
            
            .info-row {
                margin-bottom: 5px;
                font-size: 10pt;
            }
            
            .section {
                margin-bottom: 15px;
            }
            
            .signature-section {
                margin-top: 20px;
            }
            
            .signature-line {
                margin-top: 25px;
            }
            
            .footer {
                margin-top: 15px;
                font-size: 8pt;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- CABEÇALHO ELEGANTE -->
        <div class="header">
            <div class="company-name">{{ $credencial->nome_fantasia ?? $credencial->razao_social ?? 'Empresa' }}</div>
        </div>

        <!-- TÍTULO PRINCIPAL -->
        <div class="document-title">Documento de Serviço</div>

        <!-- Informações da Ordem de Serviço -->
        <div class="section">
            <div class="section-title">Informações da Ordem de Serviço</div>
                                <div class="info-row">
                        <div class="info-label">Número da OS: #{{ $ordemServico->id }}</div>
                    </div>
            <div class="info-row">
                <div class="info-label">Data de Criação:</div>
                <div class="info-value">{{ $ordemServico->created_at ? $ordemServico->created_at->format('d/m/Y H:i') : 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Status:</div>
                <div class="info-value">{{ ucfirst($ordemServico->status) }}</div>
            </div>
        </div>

        <!-- Dados do Cliente -->
        <div class="section">
            <div class="section-title">Dados do Cliente</div>
            <div class="info-row">
                <div class="info-label">Nome:</div>
                <div class="info-value">{{ $ordemServico->cliente->nome ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">CPF/CNPJ:</div>
                <div class="info-value">{{ $ordemServico->cliente->cpf_cnpj ?? 'N/A' }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Telefone:</div>
                <div class="info-value">{{ $ordemServico->cliente->telefone ?? 'N/A' }}</div>
            </div>
        </div>

        <!-- DETALHES DO SERVIÇO -->
        <div class="service-details">
            <strong>Descrição do Serviço:</strong><br>
            {{ $ordemServico->descricao_servico ?? 'N/A' }}
        </div>



        <!-- VALOR TOTAL -->
        <div class="total-section">
            <div class="total-value">Valor Total: R$ {{ number_format($ordemServico->orcamento ?? 0, 2, ',', '.') }}</div>
        </div>

        <!-- ASSINATURAS -->
        <div class="signature-section">
            <div class="signature-box">
                <div class="signature-line">Assinatura do Cliente</div>
            </div>
            <div class="signature-box">
                <div class="signature-line">Assinatura da Empresa</div>
            </div>
        </div>

        <!-- RODAPÉ -->
        <div class="footer">
            <div class="footer-company">{{ $credencial->nome_fantasia ?? $credencial->razao_social ?? 'Empresa' }}</div>
            CNPJ: {{ $credencial->cnpj ?? 'N/A' }}
            @if($credencial->logradouro)
                <br>{{ $credencial->logradouro }}, {{ $credencial->numero }}
                @if($credencial->complemento) - {{ $credencial->complemento }}@endif
                @if($credencial->bairro) - {{ $credencial->bairro }}@endif, 
                {{ $credencial->municipio ?? 'Cidade' }}, {{ $credencial->uf ?? 'UF' }} - CEP: {{ $credencial->cep ?? 'N/A' }} - Tel: {{ $credencial->telefone ?? 'N/A' }}
            @else
                <br>Endereço não informado - Tel: {{ $credencial->telefone ?? 'N/A' }}
            @endif
        </div>
    </div>
</body>
</html> 