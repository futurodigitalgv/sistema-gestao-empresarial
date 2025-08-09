<?php
// CORREÇÕES TEMPORÁRIAS PARA O DANFE
// Substitua estas linhas no arquivo: /var/www/microservico-nfe/app/Services/NFeService.php

// === CORREÇÃO 1: VALOR TOTAL ===
// Localize a linha ~1525 e substitua por:
$valorTotal = (string) $total->vNF;
Log::info('DEBUG - Valor total extraído:', [
    'valorTotal' => $valorTotal,
    'valorTotal_float' => (float)$valorTotal
]);

// === CORREÇÃO 2: MUNICÍPIO ===
// Localize a linha ~1318 e substitua por:
$municipio = (string) $enderDest->xMun;
$enderecoDestinatario = $logradouro . ', ' . $numero . ' - ' . $bairro;
Log::info('DEBUG - Município extraído:', [
    'municipio' => $municipio,
    'endereco' => $enderecoDestinatario
]);

// === CORREÇÃO 3: HTML DO VALOR TOTAL ===
// Localize a linha que mostra "Valor Total da Nota:" e substitua por:
"<div class='info-row'>
    <span class='info-label'>Valor Total da Nota:</span>
    <span>R$ " . number_format((float)$valorTotal, 2, ',', '.') . "</span>
</div>";

// === CORREÇÃO 4: HTML DO MUNICÍPIO ===
// Localize a linha que mostra "Município:" e substitua por:
"<div class='info-row'>
    <span class='info-label'>Município:</span>
    <span>{$municipio}</span>
</div>";

// === CORREÇÃO 5: REMOVER QR CODE ===
// Remova ou comente as linhas que geram QR code:
// $qrCodeData = $this->gerarQRCodeOficial($chave, $dados);
// $qrCodeUrl = $qrCodeData['url'];
// $qrCodeImage = $qrCodeData['qr_code_image'];

// === INSTRUÇÕES ===
echo "INSTRUÇÕES:\n";
echo "1. Acesse o servidor via FTP/cPanel\n";
echo "2. Navegue até: /var/www/microservico-nfe/app/Services/\n";
echo "3. Edite o arquivo: NFeService.php\n";
echo "4. Aplique as correções acima\n";
echo "5. Salve o arquivo\n";
echo "6. Teste uma nova NFe\n";
?> 