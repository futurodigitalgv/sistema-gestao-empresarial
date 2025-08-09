# Configuração do Microserviço NFe

## Problema Identificado

O sistema principal (Hostgator) não está conseguindo acessar o microserviço NFe (VPS) devido a erro 404.

## Solução

### 1. Configurar a URL do Microserviço

No arquivo `.env` do sistema principal (Hostgator), **CORRIGIR** as seguintes linhas:

```env
# REMOVER ou COMENTAR estas linhas incorretas:
# NFE_API_URL=http://nfe.minhagestaopro.com/api/nfe/emitir
# NFE_API_URL=http://31.972450.161pi/emitir-nf

# ADICIONAR esta linha correta:
NFE_API_URL=http://31.97245161i/emitir-nfe
```

**IMPORTANTE**: 
- Use o IP da VPS: `310.97.2450.161`
- Use a rota correta: `/api/emitir-nfe` (não `/api/emitir-nf`)
- Mantenha apenas UMA linha de configuração

###2rificar se o Microserviço está Funcionando

Acesse no navegador: `http://31.97.2450.161pi/test`

Deve retornar: `{"status:,essage":"Microserviço NFe funcionando}`

###3. Testar a Conexão

Se o teste acima não funcionar, verifique:

1 **Firewall da VPS**: Libere a porta 80/4432 **Apache/Nginx**: Configure para aceitar requisições externas
3. **Laravel**: Verifique se o arquivo `.htaccess` está correto

### 4 Logs para Debug

Os logs agora incluem:
- URL do microserviço sendo usada
- Dados enviados para o microserviço
- Resposta completa do microserviço
- Status do protocolo da SEFAZ

### 5. Comandos para Verificar

Na VPS, execute:
```bash
# Verificar se o Apache está rodando
sudo systemctl status apache2

# Verificar logs do Apache
sudo tail -f /var/log/apache2r.log

# Verificar logs do Laravel
tail -f /var/www/microservico-nfe/storage/logs/laravel.log

# Verificar se o arquivo .htaccess existe
ls -la /var/www/microservico-nfe/public/.htaccess
```

### 6iguração do Apache (se necessário)

No arquivo `/etc/apache2ites-available/000efault.conf`:

```apache
<VirtualHost *:80>
    DocumentRoot /var/www/microservico-nfe/public
    
    <Directory /var/www/microservico-nfe/public>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/error.log
    CustomLog ${APACHE_LOG_DIR}/access.log combined
</VirtualHost>
```

Depois execute:
```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

###7 Verificar Permissões

```bash
# Na VPS, verificar permissões dos arquivos
sudo chown -R www-data:www-data /var/www/microservico-nfe
sudo chmod -R 755/var/www/microservico-nfe
sudo chmod -R 775/var/www/microservico-nfe/storage
```

### 8este Manual da API

Após corrigir o `.env`, teste manualmente:

```bash
# No sistema principal, teste a URL
curl -X POST http://31.97245161/api/emitir-nfe \
  -H "Content-Type: application/json\
  -d{"test": data"}'
```

### 9impar Cache do Laravel

Após alterar o `.env`, limpe o cache:

```bash
php artisan config:clear
php artisan cache:clear
```

## Passos para Resolver
1 **Edite o arquivo `.env`** e corrija a URL conforme mostrado acima
2 **Teste a conexão** acessando `http://31.97245.161/api/test`
3. **Se o teste falhar**, execute os comandos de verificação na VPS
4 **Limpe o cache** do Laravel após alterar o `.env`
5 **Teste a emissão de NFe** e verifique os logs 