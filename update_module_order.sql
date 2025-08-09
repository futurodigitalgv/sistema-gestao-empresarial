-- =====================================================
-- SCRIPT PARA ATUALIZAR ORDEM DOS MÓDULOS
-- =====================================================

-- 1. Verificar módulos existentes
SELECT 'MÓDULOS EXISTENTES:' as info;
SELECT id, nome, slug, `order` FROM modules ORDER BY `order` ASC;

-- 2. Adicionar campo order se não existir
ALTER TABLE modules ADD COLUMN IF NOT EXISTS `order` INT DEFAULT 0 AFTER `slug`;

-- 3. Atualizar a ordem dos módulos conforme solicitado
-- Vendas
UPDATE modules SET `order` = 1 WHERE slug IN ('vendas', 'vendas.index');

-- Ordem de Serviço
UPDATE modules SET `order` = 2 WHERE slug IN ('ordens', 'ordens.index', 'ordem_servico');

-- Relatórios
UPDATE modules SET `order` = 3 WHERE slug IN ('relatorios', 'relatorios.index');

-- Fornecedores
UPDATE modules SET `order` = 4 WHERE slug IN ('fornecedores', 'fornecedores.index');

-- Produtos
UPDATE modules SET `order` = 5 WHERE slug IN ('produtos', 'produtos.index');

-- Clientes
UPDATE modules SET `order` = 6 WHERE slug IN ('clientes', 'clientes.index');

-- Usuários
UPDATE modules SET `order` = 7 WHERE slug IN ('usuarios', 'usuarios.index', 'users');

-- Devoluções
UPDATE modules SET `order` = 8 WHERE slug IN ('devolucoes', 'devolucoes.index');

-- Renovação
UPDATE modules SET `order` = 10 WHERE slug = 'renovacao';

-- 4. Verificar o resultado final
SELECT 'ORDEM FINAL DOS MÓDULOS:' as info;
SELECT nome, slug, `order` FROM modules ORDER BY `order` ASC;

-- 5. Mostrar módulos que não foram encontrados
SELECT 'MÓDULOS COM ORDEM 0 (não encontrados):' as info;
SELECT nome, slug, `order` FROM modules WHERE `order` = 0; 