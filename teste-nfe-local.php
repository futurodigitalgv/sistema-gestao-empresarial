<?php
// Script de teste para NFe local temporária
echo "=== TESTE DE NFE LOCAL TEMPORÁRIA ===\n";

// Simular dados de uma ordem de serviço
$dados = [
    'ordem_servico_id' => 1,
    'cnpj' => '56251644000107',
    'razao_social' => 'Davy Perereira Andrade',
    'nome_fantasia' => 'Futuro Digital Solução em Celuares',
    'inscricao_estadual' => '49594850000',
    'telefone' => '33999957080',
    'endereco' => [
        'logradouro' => 'R. Santo Onofre',
        'numero' => '12',
        'bairro' => 'Vila Mariana',
        'municipio' => 'Governador Valadares',
        'uf' => 'MG',
        'cep' => '35012130'
    ],
    'cliente' => [
        'nome' => 'Cliente Teste',
        'cpf_cnpj' => '11627976655',
        'endereco' => 'Rua Teste',
        'numero' => '123',
        'bairro' => 'Centro',
        'estado' => 'MG',
        'cep' => '35000000',
        'telefone' => '33999999999',
        'email' => 'cliente@teste.com'
    ],
    'servico' => [
        'descricao' => 'Manutenção de celular - Troca de tela',
        'valor' => 150.00,
        'observacoes' => 'Serviço realizado com sucesso'
    ]
];

echo "Dados preparados para teste:\n";
echo "- Ordem de Serviço ID: " . $dados['ordem_servico_id'] . "\n";
echo "- Cliente: " . $dados['cliente']['nome'] . "\n";
echo "- Serviço: " . $dados['servico']['descricao'] . "\n";
echo "- Valor: R$ " . number_format($dados['servico']['valor'], 2, ',', '.') . "\n\n";

// Função para gerar chave temporária
function gerarChaveTemporaria($cnpj, $ordemId) {
    return '312507' . str_pad($cnpj, 14, '0', STR_PAD_LEFT) . '55' . str_pad($ordemId, 8, '0', STR_PAD_LEFT) . '01';
}

// Função para gerar XML temporário
function gerarXmlTemporario($dados, $chave) {
    $xml = '<?xml version="1.0" encoding="UTF-8"?>
<NFe xmlns="http://www.portalfiscal.inf.br/nfe">
    <infNFe versao="4.00" Id="NFe' . $chave . '">
        <ide>
            <cUF>31</cUF>
            <cNF>' . str_pad($dados['ordem_servico_id'], 8, '0', STR_PAD_LEFT) . '</cNF>
            <natOp>SERVIÇO DE MANUTENÇÃO DE CELULAR</natOp>
            <mod>55</mod>
            <serie>1</serie>
            <nNF>' . $dados['ordem_servico_id'] . '</nNF>
            <dhEmi>' . date('Y-m-d\TH:i:sP') . '</dhEmi>
            <tpNF>1</tpNF>
            <idDest>1</idDest>
            <cMunFG>3127701</cMunFG>
            <tpImp>1</tpImp>
            <tpEmis>1</tpEmis>
            <cDV>1</cDV>
            <tpAmb>2</tpAmb>
            <finNFe>1</finNFe>
            <indFinal>1</indFinal>
            <indPres>1</indPres>
            <procEmi>0</procEmi>
            <verProc>1.0</verProc>
        </ide>
        <emit>
            <CNPJ>' . $dados['cnpj'] . '</CNPJ>
            <xNome>' . htmlspecialchars($dados['razao_social']) . '</xNome>
            <xFant>' . htmlspecialchars($dados['nome_fantasia']) . '</xFant>
            <enderEmit>
                <xLgr>' . htmlspecialchars($dados['endereco']['logradouro']) . '</xLgr>
                <nro>' . $dados['endereco']['numero'] . '</nro>
                <xBairro>' . htmlspecialchars($dados['endereco']['bairro']) . '</xBairro>
                <cMun>3127701</cMun>
                <xMun>' . htmlspecialchars($dados['endereco']['municipio']) . '</xMun>
                <UF>' . $dados['endereco']['uf'] . '</UF>
                <CEP>' . preg_replace('/\D/', '', $dados['endereco']['cep']) . '</CEP>
                <cPais>1058</cPais>
                <xPais>Brasil</xPais>
                <fone>' . preg_replace('/\D/', '', $dados['telefone']) . '</fone>
            </enderEmit>
            <IE>' . $dados['inscricao_estadual'] . '</IE>
            <CRT>1</CRT>
        </emit>
        <dest>
            <CPF>' . $dados['cliente']['cpf_cnpj'] . '</CPF>
            <xNome>' . htmlspecialchars($dados['cliente']['nome']) . '</xNome>
            <enderDest>
                <xLgr>' . htmlspecialchars($dados['cliente']['endereco']) . '</xLgr>
                <nro>' . $dados['cliente']['numero'] . '</nro>
                <xBairro>' . htmlspecialchars($dados['cliente']['bairro']) . '</xBairro>
                <cMun>3127701</cMun>
                <xMun>Governador Valadares</xMun>
                <UF>' . $dados['cliente']['estado'] . '</UF>
                <CEP>' . preg_replace('/\D/', '', $dados['cliente']['cep']) . '</CEP>
                <cPais>1058</cPais>
                <xPais>Brasil</xPais>
                <fone>' . preg_replace('/\D/', '', $dados['cliente']['telefone']) . '</fone>
            </enderDest>
            <indIEDest>9</indIEDest>
            <email>' . $dados['cliente']['email'] . '</email>
        </dest>
        <det nItem="1">
            <prod>
                <cProd>001</cProd>
                <cEAN>SEM GTIN</cEAN>
                <xProd>' . htmlspecialchars($dados['servico']['descricao']) . '</xProd>
                <NCM>00000000</NCM>
                <CFOP>5932</CFOP>
                <uCom>UN</uCom>
                <qCom>1</qCom>
                <vUnCom>' . number_format($dados['servico']['valor'], 2, '.', '') . '</vUnCom>
                <vProd>' . number_format($dados['servico']['valor'], 2, '.', '') . '</vProd>
                <cEANTrib>SEM GTIN</cEANTrib>
                <uTrib>UN</uTrib>
                <qTrib>1</qTrib>
                <vUnTrib>' . number_format($dados['servico']['valor'], 2, '.', '') . '</vUnTrib>
                <indTot>1</indTot>
            </prod>
            <imposto>
                <ICMS>
                    <ICMSSN102>
                        <orig>0</orig>
                        <CSOSN>102</CSOSN>
                    </ICMSSN102>
                </ICMS>
                <PIS>
                    <PISNT>
                        <CST>04</CST>
                    </PISNT>
                </PIS>
                <COFINS>
                    <COFINSNT>
                        <CST>04</CST>
                    </COFINSNT>
                </COFINS>
            </imposto>
        </det>
        <total>
            <ICMSTot>
                <vBC>0.00</vBC>
                <vICMS>0.00</vICMS>
                <vICMSDeson>0.00</vICMSDeson>
                <vFCP>0.00</vFCP>
                <vBCST>0.00</vBCST>
                <vST>0.00</vST>
                <vFCPST>0.00</vFCPST>
                <vFCPSTRet>0.00</vFCPSTRet>
                <vProd>' . number_format($dados['servico']['valor'], 2, '.', '') . '</vProd>
                <vFrete>0.00</vFrete>
                <vSeg>0.00</vSeg>
                <vDesc>0.00</vDesc>
                <vII>0.00</vII>
                <vIPI>0.00</vIPI>
                <vIPIDevol>0.00</vIPIDevol>
                <vPIS>0.00</vPIS>
                <vCOFINS>0.00</vCOFINS>
                <vOutro>0.00</vOutro>
                <vNF>' . number_format($dados['servico']['valor'], 2, '.', '') . '</vNF>
            </ICMSTot>
        </total>
        <transp>
            <modFrete>9</modFrete>
        </transp>
        <pag>
            <detPag>
                <indPag>0</indPag>
                <tPag>01</tPag>
                <vPag>' . number_format($dados['servico']['valor'], 2, '.', '') . '</vPag>
            </detPag>
        </pag>
    </infNFe>
</NFe>';
    
    return $xml;
}

// Função para gerar HTML do PDF
function gerarHtmlTemporario($dados, $chave) {
    $html = '
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>DANFE - NFe de Serviço</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; }
            .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
            .title { font-size: 18px; font-weight: bold; }
            .info { margin: 10px 0; }
            .info strong { display: inline-block; width: 150px; }
            .warning { background-color: #fff3cd; border: 1px solid #ffeaa7; padding: 10px; margin: 10px 0; border-radius: 5px; }
            .warning strong { color: #856404; }
            table { width: 100%; border-collapse: collapse; margin: 20px 0; }
            th, td { border: 1px solid #000; padding: 8px; text-align: left; }
            th { background-color: #f0f0f0; }
            .footer { margin-top: 30px; text-align: center; font-size: 10px; }
        </style>
    </head>
    <body>
        <div class="header">
            <div class="title">DANFE - Documento Auxiliar da Nota Fiscal Eletrônica</div>
            <div>NFe de Serviço - Ordem #' . $dados['ordem_servico_id'] . '</div>
            <div>Chave de Acesso: ' . $chave . '</div>
        </div>
        
        <div class="warning">
            <strong>⚠️ ATENÇÃO:</strong> Esta é uma NFe temporária gerada localmente devido à VPS estar offline.
            Para obter a NFe oficial, aguarde a VPS voltar online e reemita a NFe.
        </div>
        
        <div class="info">
            <strong>Emitente:</strong> ' . htmlspecialchars($dados['razao_social']) . ' - CNPJ: ' . $dados['cnpj'] . '
        </div>
        
        <div class="info">
            <strong>Destinatário:</strong> ' . htmlspecialchars($dados['cliente']['nome']) . ' - CPF: ' . $dados['cliente']['cpf_cnpj'] . '
        </div>
        
        <div class="info">
            <strong>Data de Emissão:</strong> ' . date('d/m/Y H:i:s') . '
        </div>
        
        <div class="info">
            <strong>Natureza da Operação:</strong> SERVIÇO DE MANUTENÇÃO DE CELULAR
        </div>
        
        <table>
            <tr>
                <th>Descrição do Serviço</th>
                <th>Qtd</th>
                <th>Valor Unit.</th>
                <th>Valor Total</th>
            </tr>
            <tr>
                <td>' . htmlspecialchars($dados['servico']['descricao']) . '</td>
                <td>1</td>
                <td>R$ ' . number_format($dados['servico']['valor'], 2, ',', '.') . '</td>
                <td>R$ ' . number_format($dados['servico']['valor'], 2, ',', '.') . '</td>
            </tr>
        </table>
        
        <div class="info">
            <strong>Valor Total da Nota:</strong> R$ ' . number_format($dados['servico']['valor'], 2, ',', '.') . '
        </div>
        
        <div class="footer">
            <p>Este é um documento auxiliar temporário da Nota Fiscal Eletrônica.</p>
            <p>NFe gerada localmente - VPS offline</p>
            <p>Para verificar a autenticidade da NFe oficial, acesse: www.nfe.fazenda.gov.br</p>
        </div>
    </body>
    </html>';
    
    return $html;
}

// Gerar chave temporária
$chaveTemporaria = gerarChaveTemporaria($dados['cnpj'], $dados['ordem_servico_id']);

echo "Gerando NFe local temporária...\n";
echo "- Chave temporária: " . $chaveTemporaria . "\n";

// Gerar XML
$xml = gerarXmlTemporario($dados, $chaveTemporaria);
echo "- XML gerado: " . strlen($xml) . " caracteres\n";

// Gerar HTML
$html = gerarHtmlTemporario($dados, $chaveTemporaria);
echo "- HTML gerado: " . strlen($html) . " caracteres\n";

// Salvar arquivos (se possível)
$ordemId = $dados['ordem_servico_id'];
$xmlPath = "nfe_{$ordemId}.xml";
$htmlPath = "nfe_{$ordemId}.html";

if (file_put_contents($xmlPath, $xml)) {
    echo "- XML salvo em: " . $xmlPath . "\n";
} else {
    echo "- Erro ao salvar XML\n";
}

if (file_put_contents($htmlPath, $html)) {
    echo "- HTML salvo em: " . $htmlPath . "\n";
} else {
    echo "- Erro ao salvar HTML\n";
}

echo "\n✅ SUCESSO: NFe local temporária gerada!\n";
echo "- Esta NFe é válida apenas localmente\n";
echo "- Quando a VPS voltar online, gere a NFe oficial\n";
echo "- Arquivos criados: {$xmlPath}, {$htmlPath}\n";

echo "\n=== FIM DO TESTE ===\n";
?> 