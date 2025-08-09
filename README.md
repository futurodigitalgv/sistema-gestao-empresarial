# 🏢 Sistema de Gestão Empresarial

Sistema completo de gestão empresarial desenvolvido em Laravel, com funcionalidades para vendas, ordens de serviço, estoque, relatórios financeiros e emissão de NFe.

## 🚀 Funcionalidades Principais

### 📊 Gestão de Vendas
- ✅ Criação e gerenciamento de vendas
- ✅ **Cancelamento de vendas** com reversão automática de estoque
- ✅ Controle de parcelas e boletos
- ✅ Emissão de NFe integrada
- ✅ Relatórios detalhados de vendas

### 🔧 Ordens de Serviço
- ✅ Criação e acompanhamento de ordens de serviço
- ✅ **Sistema de pagamento para OS** (dinheiro, PIX, cartão, boleto)
- ✅ Geração automática de parcelas com juros
- ✅ Integração com contas a receber
- ✅ Geração de documentos de serviço

### 💰 Gestão Financeira
- ✅ Relatório de contas a receber (vendas + ordens de serviço)
- ✅ Balanço financeiro completo
- ✅ Relatório de comissões
- ✅ Controle de clientes frequentes

### 📦 Controle de Estoque
- ✅ Gestão de produtos e fornecedores
- ✅ Controle de quantidade e estoque mínimo
- ✅ Reversão automática no cancelamento de vendas

### 🔐 Sistema de Credenciais
- ✅ Controle de acesso por planos
- ✅ Integração com Mercado Pago para pagamentos
- ✅ Renovação automática de credenciais

## 🛠️ Tecnologias Utilizadas

- **Backend**: Laravel 10+ (PHP 8.1+)
- **Frontend**: Blade Templates + Bootstrap 5
- **Banco de Dados**: MySQL
- **Pagamentos**: Mercado Pago API
- **NFe**: Microserviço próprio
- **PDF**: DomPDF
- **Autenticação**: Laravel Auth

## 📋 Requisitos do Sistema

- PHP 8.1 ou superior
- MySQL 5.7 ou superior
- Composer
- Node.js (para assets)
- Extensões PHP: PDO, Mbstring, OpenSSL, JSON, Curl

## ⚙️ Instalação

### 1. Clone o repositório
```bash
git clone https://github.com/seu-usuario/sistema-gestao.git
cd sistema-gestao
```

### 2. Instale as dependências
```bash
composer install
npm install && npm run build
```

### 3. Configure o ambiente
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configure o banco de dados
Edite o arquivo `.env` com suas configurações de banco:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gestao
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

### 5. Execute as migrações
```bash
php artisan migrate
```

### 6. Execute as atualizações SQL personalizadas
```bash
php artisan sql:executar-updates
```

### 7. Configure o Mercado Pago (opcional)
No arquivo `.env`, adicione suas credenciais:
```env
MERCADOPAGO_ACCESS_TOKEN=seu_access_token
MERCADOPAGO_PUBLIC_KEY=sua_public_key
```

## 🎯 Funcionalidades Recém-Implementadas

### 🚫 Cancelamento de Vendas
- Botão de cancelar no relatório de vendas
- Reversão automática de quantidade dos produtos
- Cancelamento de parcelas pendentes
- Exclusão das vendas canceladas dos relatórios financeiros

### 💳 Pagamento em Ordens de Serviço
- Configuração de pagamento (dinheiro, PIX, cartão, boleto)
- Cálculo automático de parcelas com juros
- Definição de melhor dia de vencimento
- Integração com relatório de contas a receber

## 📖 Como Usar

### Cancelar uma Venda
1. Acesse **Relatórios > Vendas**
2. Clique no botão vermelho **❌** ao lado da venda
3. Confirme o cancelamento
4. A quantidade dos produtos será automaticamente revertida

### Configurar Pagamento de OS
1. Acesse **Ordem de Serviço > Listar**
2. Clique em **Pagamento** para ordens concluídas
3. Escolha a forma de pagamento
4. Configure parcelas e juros (se boleto)
5. As parcelas aparecerão no relatório de contas a receber

## 🔧 Comandos Úteis

```bash
# Executar atualizações de banco
php artisan sql:executar-updates

# Testar pagamento de credencial
php artisan testar:pagamento {credencial_id}

# Ativar credencial manualmente
php artisan credencial:ativar {credencial_id}

# Testar parcelas de OS
php artisan testar:parcelas-os {ordem_id} --criar
```

## 📁 Estrutura do Projeto

```
app/
├── Console/Commands/     # Comandos Artisan personalizados
├── Http/Controllers/     # Controladores da aplicação
├── Models/              # Modelos Eloquent
├── Services/            # Serviços (MercadoPago, NFe)
└── ...

resources/
├── views/              # Templates Blade
└── ...

database/
├── migrations/         # Migrações do banco
└── ...
```

## 🤝 Contribuição

1. Faça um fork do projeto
2. Crie uma branch para sua feature (`git checkout -b feature/nova-funcionalidade`)
3. Commit suas mudanças (`git commit -am 'Adiciona nova funcionalidade'`)
4. Push para a branch (`git push origin feature/nova-funcionalidade`)
5. Abra um Pull Request

## 📞 Suporte

Para suporte e dúvidas:
- 📧 Email: seu-email@exemplo.com
- 💬 WhatsApp: (xx) xxxxx-xxxx

## 📄 Licença

Este projeto está sob a licença MIT. Veja o arquivo [LICENSE](LICENSE) para mais detalhes.

---

**Desenvolvido com ❤️ para facilitar a gestão do seu negócio!**