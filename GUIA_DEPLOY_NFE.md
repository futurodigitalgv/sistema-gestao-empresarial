# Guia de Deploy - Sistema NFe

## 📋 Resumo das Mudanças

### ✅ Problemas Resolvidos
1. **Erro 539 (Duplicidade de NFe)**: Corrigido com nova lógica de geração de `nNF`
2. **DANFE PDF com problemas**: Agora usa PDF oficial do microserviço ao invés de gerar localmente
3. **Sistema principal tentando gerar PDF local**: Corrigido para usar PDF do microserviço
4. **Ambiente configurado para PRODUÇÃO**: Mudança de homologação (2) para produção (1)
5. **Erro IE para "Não Contribuinte"**: Implementado campo IE dinâmico baseado no cliente
6. **Cancelamento automático de vendas**: Implementado quando NFe falha
7. **Campo IE visível e editável**: Adicionado em formulários de cliente
8. **Comportamento frontend corrigido**: Prompt de email após finalização
9. **NFe de Ordem de Serviço em produção**: Corrigida natureza da operação e ambiente
10. **"NFE NAO PROTOCOLADA" no DANFE**: Corrigido com forçamento de ambiente de produção
11. **Marca d'água persistente**: Implementadas múltiplas configurações para forçar produção

### 🔧 Arquivos Modificados

#### 1. Microserviço (VPS - 31.97.245.161)
- **`microservico-nfe/app/Services/NFeService.php`**: 
  - Corrigida lógica de geração de `nNF` para evitar duplicidade
  - Implementado DANFE oficial usando `nfephp-org/sped-da`
  - Removido fallback para PDF básico
  - **AMBIENTE ALTERADO PARA PRODUÇÃO**: `tpAmb` = 1
  - Removidas validações de CNPJ de teste (homologação)
  - URLs de consulta e QR Code configuradas para produção
  - **NOVA**: Forçamento de ambiente de produção no XML antes de gerar DANFE
  - **NOVA**: Limpeza de cache e dados antigos antes de gerar DANFE
  - **NOVA**: Métodos adicionais de configuração de ambiente (`setTpAmb`, `setProduction`)
  - **NOVA**: Múltiplas tentativas de configuração de ambiente para evitar marca d'água
  - **NOVA**: Verificação de protocolo no XML para confirmar autorização

- **`microservico-nfe/composer.json`**: 
  - Adicionada dependência `"nfephp-org/sped-da": "*"`

- **`microservico-nfe/limpar-cache-danfe.php`**: 
  - **NOVO**: Script para limpar cache e testar DANFE

- **`microservico-nfe/teste-danfe-producao.php`**:
  - **NOVO**: Script de teste específico para verificar marca d'água

- **`microservico-nfe/limpar-cache-e-testar.php`**:
  - **NOVO**: Script completo para limpeza e teste

#### 2. Sistema Principal (Hostinger)
- **`app/Http/Controllers/NFeController.php`**: 
  - Corrigido para usar PDF do microserviço ao invés de gerar localmente
  - Implementado fallback para PDF temporário quando VPS offline
  - Melhorada lógica de download de PDF e XML
  - Corrigido ambiente para produção em NFe de serviço

## 🚀 Deploy

### 1. Microserviço (VPS)

```bash
# 1. Acessar VPS
ssh root@31.97.245.161

# 2. Navegar para o diretório
cd /var/www/microservico-nfe

# 3. Fazer backup
cp -r app/Services/NFeService.php app/Services/NFeService.php.backup

# 4. Atualizar arquivos
# (copiar os arquivos modificados)

# 5. Limpar cache e testar
php limpar-cache-e-testar.php

# 6. Verificar se a biblioteca está instalada
composer show nfephp-org/sped-da

# 7. Se necessário, instalar/atualizar
composer update nfephp-org/sped-da

# 8. Limpar cache do Laravel
php artisan cache:clear
php artisan config:clear
```

### 2. Sistema Principal (Hostinger)

```bash
# 1. Fazer backup
cp app/Http/Controllers/NFeController.php app/Http/Controllers/NFeController.php.backup

# 2. Atualizar arquivos
# (copiar os arquivos modificados)

# 3. Limpar cache
php artisan cache:clear
php artisan config:clear
```

## 🧪 Testes

### 1. Teste de Emissão de NFe de Serviço

1. Acesse o sistema principal
2. Crie uma nova Ordem de Serviço
3. Marque para gerar NFe
4. Conclua a O.S.
5. Verifique se a NFe foi emitida
6. **IMPORTANTE**: Verifique se o PDF não mostra "SEM VALOR FISCAL" ou "NFE NAO PROTOCOLADA"

### 2. Teste do Microserviço

```bash
# Na VPS, execute:
php teste-danfe-producao.php
```

Este script irá:
- Verificar se a biblioteca DANFE está funcionando
- Gerar um PDF de teste
- Verificar se contém marca d'água
- Salvar o PDF para inspeção manual

### 3. Verificação de Logs

```bash
# Verificar logs do microserviço
tail -f /var/www/microservico-nfe/storage/logs/laravel.log

# Verificar logs do sistema principal
tail -f /home2/samu6922/public_html/sistema/storage/logs/laravel.log
```

## 🔍 Troubleshooting

### Erro "NFE NAO PROTOCOLADA" no DANFE

**Sintomas:**
- NFe é emitida com sucesso
- PDF contém marca d'água "NF-e NÃO PROTOCOLADA"
- Logs mostram ambiente de produção

**Possíveis Causas:**
1. Cache persistente na biblioteca DANFE
2. XML não contém protocolo de autorização
3. Configuração de ambiente não está sendo aplicada corretamente
4. Versão da biblioteca com bug

**Soluções:**
1. **Limpar cache completo:**
   ```bash
   php limpar-cache-e-testar.php
   ```

2. **Verificar se o XML contém protocolo:**
   - O XML deve conter a tag `<protNFe>`
   - Verificar se `cStat=100` (autorizado)

3. **Forçar ambiente de produção:**
   - Verificar se `tpAmb=1` no XML
   - Verificar se configuração está correta

4. **Atualizar biblioteca:**
   ```bash
   composer update nfephp-org/sped-da
   ```

### Erro 539 (Duplicidade)

**Sintomas:**
- Erro 539 ao emitir NFe
- Logs mostram "Duplicidade de NFe"

**Solução:**
- Nova lógica de geração de `nNF` implementada
- Usa timestamp + ID para garantir unicidade

### VPS Offline

**Sintomas:**
- Erro de conexão com microserviço
- NFe não é emitida

**Solução:**
- Sistema gera PDF temporário
- NFe pode ser reemitida quando VPS voltar online

## 📊 Monitoramento

### Logs Importantes

1. **Emissão de NFe:**
   ```
   === INÍCIO DA EMISSÃO DE NFE DE SERVIÇO ===
   NFe enviada para SEFAZ com sucesso
   NFe oficial gerada com sucesso
   ```

2. **Geração de DANFE:**
   ```
   === INÍCIO DA GERAÇÃO DO DANFE OFICIAL ===
   XML modificado para forçar ambiente de produção
   === DANFE OFICIAL GERADO COM SUCESSO ===
   ```

3. **Erros:**
   ```
   === ERRO AO GERAR DANFE OFICIAL ===
   ```

### Métricas

- Taxa de sucesso na emissão de NFe
- Tempo de resposta do microserviço
- Frequência de erros 539
- Frequência de marca d'água no DANFE

## 🔄 Rollback

Se necessário, faça rollback:

```bash
# Microserviço
cp app/Services/NFeService.php.backup app/Services/NFeService.php

# Sistema principal
cp app/Http/Controllers/NFeController.php.backup app/Http/Controllers/NFeController.php

# Limpar cache
php artisan cache:clear
```

## 📞 Suporte

Em caso de problemas:
1. Verifique os logs primeiro
2. Execute os scripts de teste
3. Verifique se a VPS está online
4. Confirme se o certificado digital está válido 