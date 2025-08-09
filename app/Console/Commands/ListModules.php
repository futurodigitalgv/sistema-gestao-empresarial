<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Module;

class ListModules extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'modules:list';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Lista todos os módulos existentes no banco de dados';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('=== MÓDULOS EXISTENTES NO BANCO DE DADOS ===');
        
        $modules = Module::orderBy('order', 'asc')->get();
        
        if ($modules->isEmpty()) {
            $this->warn('Nenhum módulo encontrado no banco de dados.');
            return;
        }

        $this->table(
            ['ID', 'Nome', 'Slug', 'Ordem'],
            $modules->map(function ($module) {
                return [
                    $module->id,
                    $module->nome,
                    $module->slug,
                    $module->order ?? '0'
                ];
            })->toArray()
        );

        $this->info('');
        $this->info('Total de módulos: ' . $modules->count());
    }
}
