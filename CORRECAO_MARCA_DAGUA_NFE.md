# Correção da Marca d'Água "NF-e NÃO PROTOCOLADA"

## Problema Identificado

A NFe estava sendo emitida corretamente em ambiente de produção e autorizada pela SEFAZ (cStat=100), mas o PDF do DANFE estava sendo gerado com a marca d'água "NF-e NÃO PROTOCOLADA".

### Causa Raiz

O problema estava na geração do DANFE. O método `gerarDanfeOficial` estava recebendo apenas o XML da NFe assinado (`xmlAssinado`), que não contém a tag `<protNFe>` com as informações de autorização da SEFAZ. Sem essa tag, a biblioteca DANFE interpreta que a NFe não foi protocolada e adiciona a marca d'água.

### Solução Implementada

1. **Modificação do método `emitirNFeServico`**: Agora passa o XML completo com protocolo para a geração do DANFE
2. **Modificação do método `emitirNFe`**: Aplicada a mesma correção para NFe de vendas
3. **Novo método `construirXMLCompletoComProtocolo`**: Monta o XML completo com protocolo no formato `nfeProc`

## Arquivos Modificados

### 1. `microservico-nfe/app/Services/NFeService.php`

#### Mudanças no método `emitirNFeServico`:

```php
// ANTES (causava marca d'água):
$pdfContent = $this->gerarDanfeOficial($xmlAssinado, $dados);

// DEPOIS (corrigido):
$xmlCompletoComProtocolo = $response; // A resposta da SEFAZ já contém o protocolo
$pdfContent = $this->gerarDanfeOficial($xmlCompletoComProtocolo, $dados);
```

#### Mudanças no método `emitirNFe`:

```php
// ANTES (causava marca d'água):
$danfePdf = $this->gerarDanfeOficial($xmlAutorizado, $dados);

// DEPOIS (corrigido):
$xmlCompletoComProtocolo = $this->construirXMLCompletoComProtocolo($xmlAutorizado, $response);
$danfePdf = $this->gerarDanfeOficial($xmlCompletoComProtocolo, $dados);
```

#### Novo método adicionado:

```php
private function construirXMLCompletoComProtocolo($xmlNFe, $responseSEFAZ)
{
    // Monta o XML completo no formato nfeProc com protocolo
    // Estrutura: <nfeProc><NFe>...</NFe><protNFe>...</protNFe></nfeProc>
}
```

### 2. `microservico-nfe/teste-correcao-danfe.php`

Script de teste para verificar se a correção está funcionando corretamente.

## Como Aplicar a Correção

### 1. Upload dos Arquivos

Faça upload dos seguintes arquivos para a VPS:

```
microservico-nfe/app/Services/NFeService.php
microservico-nfe/teste-correcao-danfe.php
```

### 2. Teste da Correção

Execute o script de teste na VPS:

```bash
cd /caminho/para/microservico-nfe
php teste-correcao-danfe.php
```

### 3. Teste de Emissão

1. Emita uma nova NFe de serviço através do sistema
2. Verifique se o PDF gerado não contém mais a marca d'água
3. Confirme que a NFe está sendo autorizada corretamente (cStat=100)

## Verificação da Correção

### Logs Esperados

Após a correção, você deve ver nos logs:

```
[INFO] XML completo com protocolo construído com sucesso
[INFO] DANFE oficial gerado com protocolo
[INFO] XML contém protocolo - NFe foi autorizada pela SEFAZ
```

### Estrutura do XML Corrigido

O XML passado para o DANFE agora deve ter a estrutura:

```xml
<?xml version="1.0" encoding="UTF-8"?>
<nfeProc versao="4.00" xmlns="http://www.portalfiscal.inf.br/nfe">
    <NFe>
        <!-- XML da NFe assinado -->
    </NFe>
    <protNFe versao="4.00">
        <infProt>
            <cStat>100</cStat>
            <xMotivo>Autorizado o uso da NF-e</xMotivo>
            <!-- Outras informações do protocolo -->
        </infProt>
    </protNFe>
</nfeProc>
```

## Benefícios da Correção

1. **Eliminação da marca d'água**: O DANFE será gerado sem a marca d'água "NF-e NÃO PROTOCOLADA"
2. **Conformidade com a SEFAZ**: O PDF reflete corretamente o status de autorização da NFe
3. **Validade legal**: O documento está em conformidade com as exigências da Receita Federal
4. **Experiência do usuário**: Documentos profissionais sem marcas d'água desnecessárias

## Monitoramento

Após a aplicação da correção, monitore:

1. **Logs de emissão**: Verifique se não há mais avisos sobre "XML não contém protocolo"
2. **PDFs gerados**: Confirme que não há mais marca d'água
3. **Autorizações**: Mantenha o monitoramento das autorizações da SEFAZ (cStat=100)

## Rollback (se necessário)

Se houver problemas, você pode reverter para a versão anterior do arquivo `NFeService.php` que estava funcionando antes da correção.

## Suporte

Para dúvidas ou problemas com a correção, consulte:

1. Os logs detalhados do sistema
2. O script de teste `teste-correcao-danfe.php`
3. A documentação da biblioteca NFePHP
4. Os logs da SEFAZ para verificar autorizações 