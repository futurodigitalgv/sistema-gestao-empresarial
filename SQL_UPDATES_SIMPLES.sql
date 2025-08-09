-- Script SQL simples para adicionar campos de pagamento
-- Execute este script no phpMyAdmin ou no cPanel

-- Adicionar campos na tabela ordem_servicos (se não existirem)
ALTER TABLE ordem_servicos 
ADD COLUMN IF NOT EXISTS credencial_id BIGINT UNSIGNED NULL,
ADD COLUMN IF NOT EXISTS gerar_nfe BOOLEAN DEFAULT FALSE,
ADD COLUMN IF NOT EXISTS nfe_emitida BOOLEAN DEFAULT FALSE,
ADD COLUMN IF NOT EXISTS tipo_pagamento VARCHAR(50) NULL,
ADD COLUMN IF NOT EXISTS parcelas INT NULL,
ADD COLUMN IF NOT EXISTS juros_percentual DECIMAL(5,2) NULL,
ADD COLUMN IF NOT EXISTS melhor_dia_vencimento INT NULL;

-- Adicionar campo na tabela parcelas (se não existir)
ALTER TABLE parcelas 
ADD COLUMN IF NOT EXISTS ordem_servico_id BIGINT UNSIGNED NULL;

-- Tentar adicionar foreign keys (pode dar erro se já existirem)
-- Se der erro, ignore - significa que já existem

-- Foreign key para credencial_id
ALTER TABLE ordem_servicos 
ADD CONSTRAINT fk_ordem_servicos_credencial_id 
FOREIGN KEY (credencial_id) REFERENCES credenciais(id) ON DELETE CASCADE;

-- Foreign key para ordem_servico_id
ALTER TABLE parcelas 
ADD CONSTRAINT fk_parcelas_ordem_servico_id 
FOREIGN KEY (ordem_servico_id) REFERENCES ordem_servicos(id) ON DELETE CASCADE;
