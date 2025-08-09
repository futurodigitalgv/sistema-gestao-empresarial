<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Remova ou comente este bloco:
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // Mantenha apenas o bloco abaixo:
        DB::table('credenciais')->insert([
            'credencial' => 'loja1',
            'nome' => 'Loja1',
            'razao_social' => 'Loja1',
            'ativo' => true,
            'isenta' => true,
            'plano' => 'isento',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('users')->insert([
            'credencial_id' => 1,
            'usuario' => 'Admin',
            'password' => Hash::make('admin123'),
            'nome' => 'Administrador',
            'ativo' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->call(ModuleSeeder::class);
    }
}