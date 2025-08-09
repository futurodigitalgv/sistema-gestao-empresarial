-- Script SQL passo a passo para adicionar campos de pagamento
-- Execute cada comando separadamente no phpMyAdmin ou cPanel

-- 1. Adicionar credencial_id na tabela ordem_servicos
ALTER TABLE ordem_servicos ADD COLUMN credencial_id BIGINT UNSIGNED NULL;

-- 2. Adicionar gerar_nfe na tabela ordem_servicos
ALTER TABLE ordem_servicos ADD COLUMN gerar_nfe BOOLEAN DEFAULT FALSE;

-- 3. Adicionar nfe_emitida na tabela ordem_servicos
ALTER TABLE ordem_servicos ADD COLUMN nfe_emitida BOOLEAN DEFAULT FALSE;

-- 4. Adicionar tipo_pagamento na tabela ordem_servicos
ALTER TABLE ordem_servicos ADD COLUMN tipo_pagamento VARCHAR(50) NULL;

-- 5. Adicionar parcelas na tabela ordem_servicos
ALTER TABLE ordem_servicos ADD COLUMN parcelas INT NULL;

-- 6. Adicionar juros_percentual na tabela ordem_servicos
ALTER TABLE ordem_servicos ADD COLUMN juros_percentual DECIMAL(5,2) NULL;

-- 7. Adicionar melhor_dia_vencimento na tabela ordem_servicos
ALTER TABLE ordem_servicos ADD COLUMN melhor_dia_vencimento INT NULL;

-- 8. Adicionar ordem_servico_id na tabela parcelas
ALTER TABLE parcelas ADD COLUMN ordem_servico_id BIGINT UNSIGNED NULL;

-- 9. Adicionar foreign key para credencial_id (pode dar erro se já existir)
ALTER TABLE ordem_servicos ADD CONSTRAINT fk_ordem_servicos_credencial_id FOREIGN KEY (credencial_id) REFERENCES credenciais(id) ON DELETE CASCADE;

-- 10. Adicionar foreign key para ordem_servico_id (pode dar erro se já existir)
ALTER TABLE parcelas ADD CONSTRAINT fk_parcelas_ordem_servico_id FOREIGN KEY (ordem_servico_id) REFERENCES ordem_servicos(id) ON DELETE CASCADE;
