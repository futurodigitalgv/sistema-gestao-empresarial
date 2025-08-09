<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Module;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ModuleSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('modules')->truncate();
        Schema::enableForeignKeyConstraints();

        Module::insert([
            ['nome' => 'Vendas', 'slug' => 'vendas', 'order' => 1],
            ['nome' => 'Ordem de Serviço', 'slug' => 'ordens', 'order' => 2],
            ['nome' => 'Relatórios', 'slug' => 'relatorios', 'order' => 3],
            ['nome' => 'Fornecedores', 'slug' => 'fornecedores', 'order' => 4],
            ['nome' => 'Produtos', 'slug' => 'produtos', 'order' => 5],
            ['nome' => 'Clientes', 'slug' => 'clientes', 'order' => 6],
            ['nome' => 'Usuários', 'slug' => 'usuarios', 'order' => 7],
            ['nome' => 'Devoluções', 'slug' => 'devolucoes', 'order' => 8],
        ]);

        Module::firstOrCreate(
            ['slug' => 'renovacao'],
            ['nome' => 'Renovação', 'slug' => 'renovacao', 'order' => 10]
        );
    }
} 