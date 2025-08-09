# 🔄 Migração Mercado Pago: Sandbox → Produção

## 📋 Checklist de Migração

### **1. Configurar Mercado Pago para Produção**

#### **1.1 Acessar Painel Mercado Pago**
1. Acesse [mercadopago.com.br](https://mercadopago.com.br)
2. Faça login na sua conta
3. Vá em **"Desenvolvedores"** → **"Credenciais"**

#### **1.2 Obter Credenciais de Produção**
- **Access Token de Produção** (começa com `APP-`)
- **Public Key de Produção** (começa com `APP-`)

#### **1.3 Configurar Webhook de Produção**
1. Vá em **"Desenvolvedores"** → **"Webhooks"**
2. Adicione a URL: `https://minhagestaopro.com/webhook/mercadopago`
3. Selecione os eventos:
   - `payment.created`
   - `payment.updated`
   - `payment.cancelled`
   - `payment.refunded`

### **2. Atualizar Configurações do Sistema**

#### **2.1 Arquivo .env (HostGator)**
```bash
# Mercado Pago - PRODUÇÃO
MP_PUBLIC_KEY=APP-xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
MP_ACCESS_TOKEN=APP-xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
MP_ENVIRONMENT=production
```

#### **2.2 Verificar Configurações**
Execute no terminal:
```bash
php artisan config:clear
php artisan cache:clear
```

### **3. Testar Configuração**

#### **3.1 Comando de Verificação**
```bash
php artisan verificar:configuracao
```

#### **3.2 Testar API**
```bash
php artisan testar:mercadopago-detalhado 1 mensal
```

### **4. Atualizar URLs**

#### **4.1 Webhook URL**
- **Sandbox:** `https://minhagestaopro.com/webhook/mercadopago`
- **Produção:** `https://minhagestaopro.com/webhook/mercadopago` (mesma URL)

#### **4.2 Notification URL**
- **Sandbox:** `https://minhagestaopro.com/webhook/mercadopago`
- **Produção:** `https://minhagestaopro.com/webhook/mercadopago` (mesma URL)

### **5. Verificações Finais**

#### **5.1 Ambiente**
- [ ] `MP_ENVIRONMENT=production`
- [ ] Access Token começa com `APP-`
- [ ] Public Key começa com `APP-`

#### **5.2 Webhook**
- [ ] URL configurada no Mercado Pago
- [ ] Eventos selecionados
- [ ] Teste de webhook funcionando

#### **5.3 Sistema**
- [ ] Configurações atualizadas
- [ ] Cache limpo
- [ ] Teste de pagamento funcionando

### **6. Teste de Pagamento Real**

#### **6.1 Dados de Teste (Produção)**
**Cartão de Teste Válido:**
- **Número:** `4509 9535 6623 3704`
- **Nome:** `APRO`
- **Vencimento:** `11/25`
- **CVV:** `123`

**Cartão de Teste Recusado:**
- **Número:** `4000 0000 0000 0002`
- **Nome:** `OTHE`
- **Vencimento:** `11/25`
- **CVV:** `123`

### **7. Comandos Úteis**

#### **7.1 Verificar Configuração**
```bash
php artisan verificar:ambiente
```

#### **7.2 Testar Mercado Pago**
```bash
php artisan test:mercadopago
```

#### **7.3 Verificar Credenciais**
```bash
php artisan verificar:credenciais-mp
```

### **8. Arquivos a Atualizar**

1. **Arquivo .env** (HostGator)
2. **Configurações do Mercado Pago** (Painel)
3. **Webhook** (Painel Mercado Pago)

### **9. ⚠️ Importante**

- **Nunca use credenciais de Sandbox em Produção**
- **Teste com valores pequenos primeiro**
- **Monitore os logs de webhook**
- **Verifique se os pagamentos estão sendo processados**

### **10. Logs para Monitorar**

#### **10.1 Logs do Sistema**
```bash
tail -f storage/logs/laravel.log
```

#### **10.2 Logs de Webhook**
```bash
tail -f storage/logs/webhook-mercadopago.log
```

### **11. Rollback (se necessário)**

Se algo der errado, volte para Sandbox:
```bash
# .env
MP_ENVIRONMENT=sandbox
MP_PUBLIC_KEY=TEST-xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
MP_ACCESS_TOKEN=TEST-xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
```

---

## 🚀 Próximos Passos

1. **Obtenha as credenciais de produção** do Mercado Pago
2. **Atualize o arquivo .env** no HostGator
3. **Configure o webhook** no painel do Mercado Pago
4. **Teste com um pagamento real** de valor baixo
5. **Monitore os logs** para garantir que tudo está funcionando

**Precisa de ajuda com algum passo específico?** 🤔 