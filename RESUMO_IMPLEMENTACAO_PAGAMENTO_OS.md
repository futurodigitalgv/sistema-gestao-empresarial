# Resumo da Implementação - Pagamento na Ordem de Serviço

## ⚠️ PROBLEMA IDENTIFICADO - Parcelas não aparecem no relatório

**Problema:** As parcelas das ordens de serviço com pagamento em boleto não estão aparecendo no relatório de contas a receber.

**Causa:** A condição `$request->parcelas > 1` estava impedindo a criação de parcelas quando havia apenas 1 parcela.

**Solução:** Corrigida a condição para `$request->parcelas >= 1` e adicionados logs para debug.

## 📋 INSTRUÇÕES PARA RESOLVER

### 1. **Execute o Comando Artisan no Servidor**
No terminal do servidor (SSH), execute:

```bash
php artisan sql:executar-updates
```

### 2. **Como Executar no Servidor:**
1. Acesse o **SSH** do seu servidor
2. Navegue até a pasta do projeto: `cd public_html/sistema`
3. Execute: `php artisan sql:executar-updates`
4. Aguarde a execução completa

### 3. **Arquivos para Atualizar no cPanel:**
1. `app/Console/Commands/ExecutarSQLUpdates.php` (NOVO)
2. `app/Http/Controllers/OrdemServicoController.php` (CORRIGIDO)
3. `app/Http/Controllers/RelatorioController.php` (CORRIGIDO)
4. `app/Console/Commands/TestarParcelasOS.php` (NOVO)
5. `app/Models/OrdemServico.php`
6. `app/Models/Parcela.php`
7. `resources/views/ordens/index.blade.php`
8. `resources/views/ordens/show.blade.php`
9. `resources/views/relatorios/contas_receber.blade.php`
10. `routes/web.php`

## Arquivos Modificados/Criados

### 1. **app/Console/Commands/ExecutarSQLUpdates.php** (NOVO)
- **Comando Artisan:** `sql:executar-updates`
- **Funcionalidade:** Executa todos os comandos SQL necessários para adicionar campos de pagamento
- **Verificação:** Verifica se as colunas já existem antes de criá-las

### 2. **app/Http/Controllers/OrdemServicoController.php** (CORRIGIDO)
- **Método adicionado:** `configurarPagamento(Request $request, OrdemServico $ordemServico)`
- **Funcionalidade:** Valida e processa a configuração de pagamento, incluindo criação de parcelas para boleto
- **Correção:** Convertendo valores para tipos corretos antes de usar no Carbon
- **Correção:** Mudança na condição de `$request->parcelas > 1` para `$request->parcelas >= 1`
- **Logs adicionados:** Para debug da criação de parcelas
- **Linhas:** 474-540

### 3. **app/Http/Controllers/RelatorioController.php** (CORRIGIDO)
- **Método modificado:** `contasReceber()`
- **Funcionalidade:** Agora inclui parcelas de ordens de serviço além das vendas
- **Logs adicionados:** Para debug das parcelas encontradas
- **Linhas:** 398-437

### 4. **app/Console/Commands/TestarParcelasOS.php** (NOVO)
- **Comando Artisan:** `testar:parcelas-os {ordem_id}`
- **Funcionalidade:** Testa a criação de parcelas para uma ordem de serviço específica
- **Debug:** Verifica se as parcelas estão sendo criadas e aparecem no relatório

### 5. **app/Models/OrdemServico.php**
- **Campos adicionados ao $fillable:**
  - `tipo_pagamento`
  - `parcelas`
  - `juros_percentual`
  - `melhor_dia_vencimento`
  - `gerar_nfe`
  - `nfe_emitida`
  - `credencial_id`
- **Casts adicionados:**
  - `juros_percentual` => 'decimal:2'
  - `gerar_nfe` => 'boolean'
  - `nfe_emitida` => 'boolean'
- **Relacionamentos adicionados:**
  - `credencial()`
  - `parcelas()`

### 6. **app/Models/Parcela.php**
- **Campo adicionado ao $fillable:** `ordem_servico_id`
- **Relacionamento adicionado:** `ordemServico()`

### 7. **resources/views/ordens/index.blade.php**
- **Botão adicionado:** "Pagamento" para ordens concluídas
- **Modal adicionado:** `#pagamentoModal` com formulário completo
- **JavaScript adicionado:** Lógica para cálculo de boleto e manipulação do modal
- **Linhas:** 97-98 (botão), 135-200 (modal), 240-310 (JavaScript)

### 8. **resources/views/ordens/show.blade.php**
- **Seção adicionada:** Informações de pagamento e tabela de parcelas
- **Linhas:** 30-70

### 9. **resources/views/relatorios/contas_receber.blade.php**
- **Título atualizado:** "(Vendas e Ordens de Serviço)"
- **Lógica atualizada:** Para mostrar parcelas de vendas e ordens de serviço
- **Linhas:** 8, 30-60

### 10. **routes/web.php**
- **Rota adicionada:** `POST /ordens/{ordemServico}/pagamento`
- **Linha:** `Route::post('ordens/{ordemServico}/pagamento', [OrdemServicoController::class, 'configurarPagamento'])->name('ordens.pagamento');`

## Funcionalidades Implementadas

### 1. **Configuração de Pagamento**
- Escolha entre: Dinheiro, PIX, Cartão de Crédito, Cartão de Débito, Boleto
- Para boleto: configuração de parcelas (1-12x), juros (%), melhor dia de vencimento
- Cálculo automático do valor total com juros e valor por parcela

### 2. **Geração de Parcelas**
- Criação automática de parcelas para pagamentos em boleto
- Cálculo correto de datas de vencimento considerando o melhor dia
- Integração com o sistema de contas a receber

### 3. **Relatório de Contas a Receber**
- Inclui parcelas de vendas e ordens de serviço
- Agrupamento por cliente e origem (venda/ordem)
- Badges para identificar a origem de cada parcela

### 4. **Interface do Usuário**
- Modal responsivo para configuração de pagamento
- Cálculos em tempo real para boleto
- Visualização detalhada das parcelas geradas

## Como Usar

1. **Execute o comando Artisan** no servidor: `php artisan sql:executar-updates`
2. **Atualize todos os arquivos** listados acima no cPanel
3. **Acesse uma ordem de serviço concluída**
4. **Clicar no botão "Pagamento"**
5. **Selecionar a forma de pagamento**
6. **Para boleto:** configurar parcelas, juros e melhor dia
7. **Confirmar** para salvar a configuração
8. **Verificar** no relatório de contas a receber

## Comandos de Teste

### Testar Parcelas de uma Ordem Específica:
```bash
php artisan testar:parcelas-os {ordem_id}
```

### Executar SQL Updates:
```bash
php artisan sql:executar-updates
```

## Próximos Passos

1. **Execute o comando Artisan** no servidor para adicionar os campos no banco
2. **Atualizar todos os arquivos** listados acima no cPanel
3. **Testar** a funcionalidade com uma ordem de serviço
4. **Usar o comando de teste** para verificar se as parcelas estão sendo criadas
5. **Verificar** se as parcelas aparecem no relatório de contas a receber

## Arquivos para Atualizar no cPanel

1. `app/Console/Commands/ExecutarSQLUpdates.php` (NOVO)
2. `app/Http/Controllers/OrdemServicoController.php` (CORRIGIDO)
3. `app/Http/Controllers/RelatorioController.php` (CORRIGIDO)
4. `app/Console/Commands/TestarParcelasOS.php` (NOVO)
5. `app/Models/OrdemServico.php`
6. `app/Models/Parcela.php`
7. `resources/views/ordens/index.blade.php`
8. `resources/views/ordens/show.blade.php`
9. `resources/views/relatorios/contas_receber.blade.php`
10. `routes/web.php`

## Comando para Executar no Servidor

```bash
php artisan sql:executar-updates
```

## Correções Aplicadas

### Erro de Tipo no Carbon (Linha 509)
- **Problema:** `$melhorDia` estava sendo passado como string para `setDay()`
- **Solução:** Convertendo para `(int)` antes de usar
- **Código corrigido:**
  ```php
  $parcelas = (int) $request->parcelas;
  $jurosPercentual = (float) ($request->juros_percentual ?? 0);
  $melhorDia = (int) ($request->melhor_dia_vencimento ?? 10);
  ```

### Tratamento de Erro para Datas Inválidas
- **Problema:** Alguns meses não têm o dia especificado
- **Solução:** Try-catch para usar o último dia do mês quando necessário

### Condição de Criação de Parcelas
- **Problema:** `$request->parcelas > 1` impedia criação de parcelas únicas
- **Solução:** Mudança para `$request->parcelas >= 1`
- **Código corrigido:**
  ```php
  if ($request->tipo_pagamento === 'boleto' && $request->parcelas >= 1) {
  ```

### Logs de Debug Adicionados
- **OrdemServicoController:** Logs detalhados da criação de parcelas
- **RelatorioController:** Logs para verificar parcelas encontradas
- **Comando de teste:** Para verificar se as parcelas estão sendo criadas corretamente
