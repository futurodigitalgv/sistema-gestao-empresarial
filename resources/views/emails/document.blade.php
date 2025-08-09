<!DOCTYPE html>
<html>
<head>
    <title>{{ $subjectText ?? 'Documento Futuro Digital Sistemas' }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .content {
            background-color: #ffffff;
            padding: 20px;
            border: 1px solid #dee2e6;
            border-radius: 5px;
        }
        .footer {
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #dee2e6;
            font-size: 12px;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Futuro Digital Sistemas</h2>
        <p>Sistema de Gestão Empresarial</p>
    </div>
    
    <div class="content">
        <p>Prezado(a) cliente,</p>
        
        @if(str_contains($subjectText ?? '', 'XML'))
            <p>Segue anexo o <strong>XML da Nota Fiscal Eletrônica</strong> gerado pelo nosso sistema.</p>
            <p>Este arquivo XML contém todos os dados técnicos da NFe e pode ser utilizado para integração com outros sistemas.</p>
        @else
            <p>Segue anexo o <strong>DANFE (Documento Auxiliar da Nota Fiscal Eletrônica)</strong> gerado pelo nosso sistema.</p>
            <p>Este documento contém todas as informações da sua compra e pode ser utilizado para fins fiscais.</p>
        @endif
        
        <p><strong>Importante:</strong></p>
        <ul>
            <li>Este documento foi gerado eletronicamente</li>
            <li>Para consultar a autenticidade, acesse: <a href="https://www.nfe.fazenda.gov.br" target="_blank">www.nfe.fazenda.gov.br</a></li>
            <li>Em caso de dúvidas, entre em contato conosco</li>
        </ul>
    </div>
    
    <div class="footer">
        <p><strong>Atenciosamente,</strong></p>
        <p><strong>Futuro Digital Sistemas</strong></p>
        <p>Telefone: (33) 99995-7080</p>
        <p>Email: futuradigitalgv@gmail.com</p>
        <p>Este é um email automático, não é necessário responder.</p>
    </div>
</body>
</html> 