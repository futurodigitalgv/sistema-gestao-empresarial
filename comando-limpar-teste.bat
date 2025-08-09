@echo off
echo ========================================
echo    LIMPEZA DE DADOS DE TESTE
echo ========================================
echo.
echo Este comando irá remover dados de teste do sistema.
echo ATENCAO: Esta operacao nao pode ser desfeita!
echo.
pause

php limpar-dados-teste.php

echo.
echo Pressione qualquer tecla para sair...
pause >nul 