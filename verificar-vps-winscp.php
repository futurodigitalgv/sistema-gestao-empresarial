<?php

echo "=== VERIFICAÇÃO DE STATUS DA VPS ===\n\n";

// Comandos para verificar o status da VPS
$comandos = [
    'status_apache' => 'systemctl status apache2',
    'status_nginx' => 'systemctl status nginx',
    'status_php' => 'systemctl status php8.1-fpm',
    'status_mysql' => 'systemctl status mysql',
    'portas_ativas' => 'netstat -tlnp | grep :80',
    'portas_443' => 'netstat -tlnp | grep :443',
    'processos_php' => 'ps aux | grep php',
    'logs_apache' => 'tail -n 20 /var/log/apache2/error.log',
    'logs_nginx' => 'tail -n 20 /var/log/nginx/error.log',
    'espaco_disco' => 'df -h',
    'memoria' => 'free -h',
    'uptime' => 'uptime',
    'data_hora' => 'date',
    'versao_php' => 'php -v',
    'versao_apache' => 'apache2 -v',
    'certificados_ssl' => 'ls -la /etc/ssl/certs/',
    'config_apache' => 'apache2ctl -S',
    'modulos_apache' => 'apache2ctl -M',
    'status_firewall' => 'ufw status',
    'conexoes_ativas' => 'netstat -an | grep ESTABLISHED | wc -l'
];

echo "🔧 Comandos para executar na VPS via WinSCP Terminal:\n\n";

foreach ($comandos as $nome => $comando) {
    echo "📋 {$nome}:\n";
    echo "   {$comando}\n\n";
}

echo "=== INSTRUÇÕES PARA WINSCP ===\n\n";

echo "1️⃣ Conecte-se à VPS via WinSCP:\n";
echo "   - Host: 31.97.245.161\n";
echo "   - Usuário: (seu usuário)\n";
echo "   - Senha: (sua senha)\n\n";

echo "2️⃣ Abra o terminal integrado:\n";
echo "   - Clique em 'Terminal' no menu superior\n";
echo "   - Ou use Ctrl+P para abrir o terminal\n\n";

echo "3️⃣ Execute os comandos acima para verificar:\n";
echo "   - Status dos serviços web (Apache/Nginx)\n";
echo "   - Status do PHP\n";
echo "   - Logs de erro\n";
echo "   - Configurações de rede\n\n";

echo "4️⃣ Verificações específicas para o microserviço NFe:\n";
echo "   - cd /var/www/microservico-nfe\n";
echo "   - ls -la (verificar se os arquivos existem)\n";
echo "   - cat .env (verificar configurações)\n";
echo "   - tail -f storage/logs/laravel.log (ver logs em tempo real)\n";
echo "   - php artisan route:list (verificar rotas)\n";
echo "   - php artisan config:cache (limpar cache)\n\n";

echo "5️⃣ Verificar permissões:\n";
echo "   - ls -la /var/www/microservico-nfe/storage/\n";
echo "   - chmod -R 755 /var/www/microservico-nfe/storage/\n";
echo "   - chown -R www-data:www-data /var/www/microservico-nfe/\n\n";

echo "6️⃣ Reiniciar serviços se necessário:\n";
echo "   - sudo systemctl restart apache2\n";
echo "   - sudo systemctl restart php8.1-fpm\n";
echo "   - sudo systemctl restart nginx (se usar nginx)\n\n";

echo "=== POSSÍVEIS PROBLEMAS E SOLUÇÕES ===\n\n";

echo "❌ Problema: Apache não está rodando\n";
echo "   ✅ Solução: sudo systemctl start apache2\n\n";

echo "❌ Problema: PHP-FPM não está rodando\n";
echo "   ✅ Solução: sudo systemctl start php8.1-fpm\n\n";

echo "❌ Problema: Porta 80 bloqueada\n";
echo "   ✅ Solução: sudo ufw allow 80\n\n";

echo "❌ Problema: Permissões incorretas\n";
echo "   ✅ Solução: sudo chown -R www-data:www-data /var/www/\n\n";

echo "❌ Problema: Certificado SSL expirado\n";
echo "   ✅ Solução: Renovar certificado SSL\n\n";

echo "❌ Problema: Disco cheio\n";
echo "   ✅ Solução: Limpar logs e arquivos temporários\n\n";

echo "=== COMANDOS DE EMERGÊNCIA ===\n\n";

echo "🆘 Se a VPS não responder:\n";
echo "   - Reiniciar Apache: sudo systemctl restart apache2\n";
echo "   - Reiniciar PHP: sudo systemctl restart php8.1-fpm\n";
echo "   - Reiniciar servidor: sudo reboot\n\n";

echo "🆘 Se o microserviço não funcionar:\n";
echo "   - cd /var/www/microservico-nfe\n";
echo "   - php artisan config:clear\n";
echo "   - php artisan cache:clear\n";
echo "   - php artisan route:clear\n";
echo "   - composer dump-autoload\n\n";

echo "=== FIM DAS INSTRUÇÕES ===\n"; 