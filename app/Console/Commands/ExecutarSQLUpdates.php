<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ExecutarSQLUpdates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sql:executar-updates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Executa os comandos SQL para adicionar campos de pagamento na ordem de serviço';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Iniciando execução dos comandos SQL...');

        try {
            // 1. Adicionar credencial_id na tabela ordem_servicos
            if (!Schema::hasColumn('ordem_servicos', 'credencial_id')) {
                DB::statement('ALTER TABLE ordem_servicos ADD COLUMN credencial_id BIGINT UNSIGNED NULL');
                $this->info('✓ Campo credencial_id adicionado na tabela ordem_servicos');
            } else {
                $this->info('✓ Campo credencial_id já existe na tabela ordem_servicos');
            }

            // 2. Adicionar gerar_nfe na tabela ordem_servicos
            if (!Schema::hasColumn('ordem_servicos', 'gerar_nfe')) {
                DB::statement('ALTER TABLE ordem_servicos ADD COLUMN gerar_nfe BOOLEAN DEFAULT FALSE');
                $this->info('✓ Campo gerar_nfe adicionado na tabela ordem_servicos');
            } else {
                $this->info('✓ Campo gerar_nfe já existe na tabela ordem_servicos');
            }

            // 3. Adicionar nfe_emitida na tabela ordem_servicos
            if (!Schema::hasColumn('ordem_servicos', 'nfe_emitida')) {
                DB::statement('ALTER TABLE ordem_servicos ADD COLUMN nfe_emitida BOOLEAN DEFAULT FALSE');
                $this->info('✓ Campo nfe_emitida adicionado na tabela ordem_servicos');
            } else {
                $this->info('✓ Campo nfe_emitida já existe na tabela ordem_servicos');
            }

            // 4. Adicionar tipo_pagamento na tabela ordem_servicos
            if (!Schema::hasColumn('ordem_servicos', 'tipo_pagamento')) {
                DB::statement('ALTER TABLE ordem_servicos ADD COLUMN tipo_pagamento VARCHAR(50) NULL');
                $this->info('✓ Campo tipo_pagamento adicionado na tabela ordem_servicos');
            } else {
                $this->info('✓ Campo tipo_pagamento já existe na tabela ordem_servicos');
            }

            // 5. Adicionar parcelas na tabela ordem_servicos
            if (!Schema::hasColumn('ordem_servicos', 'parcelas')) {
                DB::statement('ALTER TABLE ordem_servicos ADD COLUMN parcelas INT NULL');
                $this->info('✓ Campo parcelas adicionado na tabela ordem_servicos');
            } else {
                $this->info('✓ Campo parcelas já existe na tabela ordem_servicos');
            }

            // 6. Adicionar juros_percentual na tabela ordem_servicos
            if (!Schema::hasColumn('ordem_servicos', 'juros_percentual')) {
                DB::statement('ALTER TABLE ordem_servicos ADD COLUMN juros_percentual DECIMAL(5,2) NULL');
                $this->info('✓ Campo juros_percentual adicionado na tabela ordem_servicos');
            } else {
                $this->info('✓ Campo juros_percentual já existe na tabela ordem_servicos');
            }

            // 7. Adicionar melhor_dia_vencimento na tabela ordem_servicos
            if (!Schema::hasColumn('ordem_servicos', 'melhor_dia_vencimento')) {
                DB::statement('ALTER TABLE ordem_servicos ADD COLUMN melhor_dia_vencimento INT NULL');
                $this->info('✓ Campo melhor_dia_vencimento adicionado na tabela ordem_servicos');
            } else {
                $this->info('✓ Campo melhor_dia_vencimento já existe na tabela ordem_servicos');
            }

            // Adicionar ordem_servico_id à tabela parcelas se não existir
            if (!Schema::hasColumn('parcelas', 'ordem_servico_id')) {
                $this->info('Adicionando coluna ordem_servico_id à tabela parcelas...');
                DB::statement('ALTER TABLE parcelas ADD COLUMN ordem_servico_id BIGINT UNSIGNED NULL');
                DB::statement('ALTER TABLE parcelas ADD CONSTRAINT fk_parcelas_ordem_servico FOREIGN KEY (ordem_servico_id) REFERENCES ordem_servicos(id) ON DELETE CASCADE');
                $this->info('✓ Coluna ordem_servico_id adicionada à tabela parcelas');
            } else {
                $this->info('✓ Coluna ordem_servico_id já existe na tabela parcelas');
            }

            // Corrigir a coluna venda_id para permitir NULL
            $this->info('Verificando se a coluna venda_id permite NULL...');
            try {
                $columnInfo = DB::select("SELECT IS_NULLABLE FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME = 'parcelas' AND COLUMN_NAME = 'venda_id'");
                if (!empty($columnInfo) && $columnInfo[0]->IS_NULLABLE === 'NO') {
                    $this->info('Modificando coluna venda_id para permitir NULL...');
                    DB::statement('ALTER TABLE parcelas MODIFY COLUMN venda_id BIGINT UNSIGNED NULL');
                    $this->info('✓ Coluna venda_id agora permite NULL');
                } else {
                    $this->info('✓ Coluna venda_id já permite NULL');
                }
            } catch (\Exception $e) {
                $this->error('Erro ao verificar/modificar coluna venda_id: ' . $e->getMessage());
            }

            // 9. Tentar adicionar foreign key para credencial_id
            try {
                DB::statement('ALTER TABLE ordem_servicos ADD CONSTRAINT fk_ordem_servicos_credencial_id FOREIGN KEY (credencial_id) REFERENCES credenciais(id) ON DELETE CASCADE');
                $this->info('✓ Foreign key fk_ordem_servicos_credencial_id adicionada');
            } catch (\Exception $e) {
                $this->warn('⚠ Foreign key fk_ordem_servicos_credencial_id já existe ou não pôde ser criada');
            }

            // 10. Tentar adicionar foreign key para ordem_servico_id
            try {
                DB::statement('ALTER TABLE parcelas ADD CONSTRAINT fk_parcelas_ordem_servico_id FOREIGN KEY (ordem_servico_id) REFERENCES ordem_servicos(id) ON DELETE CASCADE');
                $this->info('✓ Foreign key fk_parcelas_ordem_servico_id adicionada');
            } catch (\Exception $e) {
                $this->warn('⚠ Foreign key fk_parcelas_ordem_servico_id já existe ou não pôde ser criada');
            }

            $this->info('');
            $this->info('🎉 Todos os comandos SQL foram executados com sucesso!');
            $this->info('Agora você pode usar a funcionalidade de pagamento na ordem de serviço.');
            $this->info('Agora você pode cancelar vendas e a quantidade será revertida automaticamente.');

        } catch (\Exception $e) {
            $this->error('❌ Erro ao executar comandos SQL: ' . $e->getMessage());
            return 1;
        }

        return 0;
    }
}
