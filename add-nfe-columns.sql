-- Script para adicionar as colunas NFe à tabela vendas
-- Execute este script no seu banco de dados se tiver acesso via phpMyAdmin ou similar

-- Verificar se as colunas já existem antes de adicionar
SET @sql = '';

-- Verificar nfe_emitida
SELECT COUNT(*) INTO @exists FROM information_schema.columns 
WHERE table_schema = DATABASE() AND table_name = 'vendas' AND column_name = 'nfe_emitida';

IF @exists = 0 THEN
    SET @sql = CONCAT(@sql, 'ALTER TABLE vendas ADD COLUMN nfe_emitida BOOLEAN DEFAULT FALSE AFTER data_validade_orcamento;');
END IF;

-- Verificar nfe_chave
SELECT COUNT(*) INTO @exists FROM information_schema.columns 
WHERE table_schema = DATABASE() AND table_name = 'vendas' AND column_name = 'nfe_chave';

IF @exists = 0 THEN
    SET @sql = CONCAT(@sql, 'ALTER TABLE vendas ADD COLUMN nfe_chave VARCHAR(255) NULL AFTER nfe_emitida;');
END IF;

-- Verificar nfe_protocolo
SELECT COUNT(*) INTO @exists FROM information_schema.columns 
WHERE table_schema = DATABASE() AND table_name = 'vendas' AND column_name = 'nfe_protocolo';

IF @exists = 0 THEN
    SET @sql = CONCAT(@sql, 'ALTER TABLE vendas ADD COLUMN nfe_protocolo TEXT NULL AFTER nfe_chave;');
END IF;

-- Verificar nfe_ambiente
SELECT COUNT(*) INTO @exists FROM information_schema.columns 
WHERE table_schema = DATABASE() AND table_name = 'vendas' AND column_name = 'nfe_ambiente';

IF @exists = 0 THEN
    SET @sql = CONCAT(@sql, 'ALTER TABLE vendas ADD COLUMN nfe_ambiente INT DEFAULT 2 AFTER nfe_protocolo;');
END IF;

-- Executar as alterações se necessário
IF LENGTH(@sql) > 0 THEN
    PREPARE stmt FROM @sql;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
    SELECT 'Colunas NFe adicionadas com sucesso!' as resultado;
ELSE
    SELECT 'Todas as colunas NFe já existem!' as resultado;
END IF; 