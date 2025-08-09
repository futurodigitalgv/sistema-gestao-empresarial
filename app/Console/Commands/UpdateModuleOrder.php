<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Module;
use Illuminate\Support\Facades\Schema;

class UpdateModuleOrder extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'modules:update-order';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Atualiza a ordem dos módulos conforme especificado';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('=== VERIFICANDO MÓDULOS EXISTENTES ===');
        
        // Listar todos os módulos existentes
        $existingModules = Module::all();
        $this->info('Módulos encontrados no banco:');
        foreach ($existingModules as $module) {
            $this->line("- {$module->nome} (slug: {$module->slug}, ordem atual: {$module->order})");
        }

        $this->info('');
        $this->info('=== ATUALIZANDO ORDEM DOS MÓDULOS ===');

        // Verificar se o campo order existe, se não, criar
        if (!Schema::hasColumn('modules', 'order')) {
            $this->info('Adicionando campo order à tabela modules...');
            Schema::table('modules', function ($table) {
                $table->integer('order')->default(0)->after('slug');
            });
        }

        // Mapeamento de slugs para ordem (incluindo variações possíveis)
        $moduleOrderMapping = [
            'vendas' => ['vendas', 'vendas.index'],
            'ordens' => ['ordens', 'ordens.index', 'ordem_servico'],
            'relatorios' => ['relatorios', 'relatorios.index'],
            'fornecedores' => ['fornecedores', 'fornecedores.index'],
            'produtos' => ['produtos', 'produtos.index'],
            'clientes' => ['clientes', 'clientes.index'],
            'usuarios' => ['usuarios', 'usuarios.index', 'users'],
            'devolucoes' => ['devolucoes', 'devolucoes.index'],
            'renovacao' => ['renovacao'],
        ];

        $orderValues = [
            'vendas' => 1,
            'ordens' => 2,
            'relatorios' => 3,
            'fornecedores' => 4,
            'produtos' => 5,
            'clientes' => 6,
            'usuarios' => 7,
            'devolucoes' => 8,
            'renovacao' => 10,
        ];

        $updatedCount = 0;

        foreach ($moduleOrderMapping as $moduleType => $possibleSlugs) {
            $module = null;
            
            // Tentar encontrar o módulo por qualquer um dos slugs possíveis
            foreach ($possibleSlugs as $slug) {
                $module = Module::where('slug', $slug)->first();
                if ($module) {
                    break;
                }
            }
            
            if ($module) {
                $oldOrder = $module->order;
                $module->update(['order' => $orderValues[$moduleType]]);
                $this->info("✓ Módulo '{$module->nome}' atualizado: ordem {$oldOrder} → {$orderValues[$moduleType]}");
                $updatedCount++;
            } else {
                $this->warn("✗ Módulo do tipo '{$moduleType}' não encontrado (slugs tentados: " . implode(', ', $possibleSlugs) . ")");
            }
        }

        $this->info('');
        $this->info("=== RESULTADO FINAL ===");
        $this->info("Módulos atualizados: {$updatedCount}");
        
        // Mostrar ordem final
        $finalModules = Module::orderBy('order', 'asc')->get();
        $this->info('Ordem final dos módulos:');
        foreach ($finalModules as $module) {
            $this->line("{$module->order}. {$module->nome} ({$module->slug})");
        }

        $this->info('');
        $this->info('Ordem dos módulos atualizada com sucesso!');
    }
}

