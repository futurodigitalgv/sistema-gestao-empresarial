-- Adicionar campos de pagamento na tabela ordem_servicos
ALTER TABLE ordem_servicos 
ADD COLUMN credencial_id BIGINT UNSIGNED NULL,
ADD COLUMN gerar_nfe BOOLEAN DEFAULT FALSE,
ADD COLUMN nfe_emitida BOOLEAN DEFAULT FALSE,
ADD COLUMN tipo_pagamento VARCHAR(50) NULL,
ADD COLUMN parcelas INT NULL,
ADD COLUMN juros_percentual DECIMAL(5,2) NULL,
ADD COLUMN melhor_dia_vencimento INT NULL;

-- Adicionar foreign key para credencial_id
ALTER TABLE ordem_servicos 
ADD CONSTRAINT fk_ordem_servicos_credencial_id 
FOREIGN KEY (credencial_id) REFERENCES credenciais(id) ON DELETE CASCADE;

-- Adicionar campo ordem_servico_id na tabela parcelas
ALTER TABLE parcelas 
ADD COLUMN ordem_servico_id BIGINT UNSIGNED NULL;

-- Adicionar foreign key para ordem_servico_id
ALTER TABLE parcelas 
ADD CONSTRAINT fk_parcelas_ordem_servico_id 
FOREIGN KEY (ordem_servico_id) REFERENCES ordem_servicos(id) ON DELETE CASCADE;

-- Atualizar credencial_id para ordens existentes (se necessário)
-- UPDATE ordem_servicos SET credencial_id = 1 WHERE credencial_id IS NULL;
