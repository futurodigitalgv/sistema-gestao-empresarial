-- Script SQL para adicionar campos de pagamento na ordem de serviço
-- Este script verifica se as colunas já existem antes de criá-las

-- Verificar e adicionar campos na tabela ordem_servicos
SET @sql = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE TABLE_SCHEMA = DATABASE() 
     AND TABLE_NAME = 'ordem_servicos' 
     AND COLUMN_NAME = 'credencial_id') = 0,
    'ALTER TABLE ordem_servicos ADD COLUMN credencial_id BIGINT UNSIGNED NULL;',
    'SELECT "Coluna credencial_id já existe na tabela ordem_servicos" as message;'
));
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE TABLE_SCHEMA = DATABASE() 
     AND TABLE_NAME = 'ordem_servicos' 
     AND COLUMN_NAME = 'gerar_nfe') = 0,
    'ALTER TABLE ordem_servicos ADD COLUMN gerar_nfe BOOLEAN DEFAULT FALSE;',
    'SELECT "Coluna gerar_nfe já existe na tabela ordem_servicos" as message;'
));
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE TABLE_SCHEMA = DATABASE() 
     AND TABLE_NAME = 'ordem_servicos' 
     AND COLUMN_NAME = 'nfe_emitida') = 0,
    'ALTER TABLE ordem_servicos ADD COLUMN nfe_emitida BOOLEAN DEFAULT FALSE;',
    'SELECT "Coluna nfe_emitida já existe na tabela ordem_servicos" as message;'
));
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE TABLE_SCHEMA = DATABASE() 
     AND TABLE_NAME = 'ordem_servicos' 
     AND COLUMN_NAME = 'tipo_pagamento') = 0,
    'ALTER TABLE ordem_servicos ADD COLUMN tipo_pagamento VARCHAR(50) NULL;',
    'SELECT "Coluna tipo_pagamento já existe na tabela ordem_servicos" as message;'
));
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE TABLE_SCHEMA = DATABASE() 
     AND TABLE_NAME = 'ordem_servicos' 
     AND COLUMN_NAME = 'parcelas') = 0,
    'ALTER TABLE ordem_servicos ADD COLUMN parcelas INT NULL;',
    'SELECT "Coluna parcelas já existe na tabela ordem_servicos" as message;'
));
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE TABLE_SCHEMA = DATABASE() 
     AND TABLE_NAME = 'ordem_servicos' 
     AND COLUMN_NAME = 'juros_percentual') = 0,
    'ALTER TABLE ordem_servicos ADD COLUMN juros_percentual DECIMAL(5,2) NULL;',
    'SELECT "Coluna juros_percentual já existe na tabela ordem_servicos" as message;'
));
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE TABLE_SCHEMA = DATABASE() 
     AND TABLE_NAME = 'ordem_servicos' 
     AND COLUMN_NAME = 'melhor_dia_vencimento') = 0,
    'ALTER TABLE ordem_servicos ADD COLUMN melhor_dia_vencimento INT NULL;',
    'SELECT "Coluna melhor_dia_vencimento já existe na tabela ordem_servicos" as message;'
));
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Verificar e adicionar foreign key para credencial_id
SET @sql = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
     WHERE TABLE_SCHEMA = DATABASE() 
     AND TABLE_NAME = 'ordem_servicos' 
     AND COLUMN_NAME = 'credencial_id' 
     AND CONSTRAINT_NAME = 'fk_ordem_servicos_credencial_id') = 0,
    'ALTER TABLE ordem_servicos ADD CONSTRAINT fk_ordem_servicos_credencial_id FOREIGN KEY (credencial_id) REFERENCES credenciais(id) ON DELETE CASCADE;',
    'SELECT "Foreign key fk_ordem_servicos_credencial_id já existe" as message;'
));
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Verificar e adicionar campo ordem_servico_id na tabela parcelas
SET @sql = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE TABLE_SCHEMA = DATABASE() 
     AND TABLE_NAME = 'parcelas' 
     AND COLUMN_NAME = 'ordem_servico_id') = 0,
    'ALTER TABLE parcelas ADD COLUMN ordem_servico_id BIGINT UNSIGNED NULL;',
    'SELECT "Coluna ordem_servico_id já existe na tabela parcelas" as message;'
));
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Verificar e adicionar foreign key para ordem_servico_id
SET @sql = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
     WHERE TABLE_SCHEMA = DATABASE() 
     AND TABLE_NAME = 'parcelas' 
     AND COLUMN_NAME = 'ordem_servico_id' 
     AND CONSTRAINT_NAME = 'fk_parcelas_ordem_servico_id') = 0,
    'ALTER TABLE parcelas ADD CONSTRAINT fk_parcelas_ordem_servico_id FOREIGN KEY (ordem_servico_id) REFERENCES ordem_servicos(id) ON DELETE CASCADE;',
    'SELECT "Foreign key fk_parcelas_ordem_servico_id já existe" as message;'
));
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Mostrar status final
SELECT 'Script SQL executado com sucesso!' as status;
