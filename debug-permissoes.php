<?php

// Incluir o autoload do Laravel
require_once __DIR__ . '/vendor/autoload.php';

// Inicializar o Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use App\Models\Module;
use Illuminate\Support\Facades\DB;

echo "=== DEBUG DE PERMISSÕES ===\n\n";

// 1. Verificar todos os módulos disponíveis
echo "1. MÓDULOS DISPONÍVEIS:\n";
$modules = Module::all();
foreach ($modules as $module) {
    echo "- ID: {$module->id}, Nome: {$module->nome}, Slug: {$module->slug}\n";
}

echo "\n2. USUÁRIOS E SUAS PERMISSÕES:\n";
$users = User::with('modules')->get();
foreach ($users as $user) {
    echo "\nUsuário: {$user->nome} (ID: {$user->id})\n";
    echo "- Admin: " . ($user->is_admin ? 'SIM' : 'NÃO') . "\n";
    echo "- Ativo: " . ($user->ativo ? 'SIM' : 'NÃO') . "\n";
    echo "- Módulos atribuídos:\n";
    
    if ($user->modules->count() > 0) {
        foreach ($user->modules as $module) {
            echo "  * {$module->nome} (slug: {$module->slug})\n";
        }
    } else {
        echo "  * Nenhum módulo atribuído\n";
    }
}

echo "\n3. VERIFICAÇÃO ESPECÍFICA PARA VENDAS:\n";
foreach ($users as $user) {
    echo "\nUsuário: {$user->nome}\n";
    $temPermissaoVendas = $user->is_admin || $user->modules->contains('slug', 'vendas');
    echo "- Tem permissão para vendas: " . ($temPermissaoVendas ? 'SIM' : 'NÃO') . "\n";
    
    if (!$temPermissaoVendas) {
        echo "- Motivo: ";
        if ($user->is_admin) {
            echo "É admin\n";
        } else {
            $modulosVendas = $user->modules->where('slug', 'vendas');
            if ($modulosVendas->count() == 0) {
                echo "Módulo 'vendas' não encontrado nos módulos do usuário\n";
            }
        }
    }
}

echo "\n4. VERIFICAÇÃO ESPECÍFICA PARA CLIENTES:\n";
foreach ($users as $user) {
    echo "\nUsuário: {$user->nome}\n";
    $temPermissaoClientes = $user->is_admin || $user->modules->contains('slug', 'clientes');
    echo "- Tem permissão para clientes: " . ($temPermissaoClientes ? 'SIM' : 'NÃO') . "\n";
    
    if (!$temPermissaoClientes) {
        echo "- Motivo: ";
        if ($user->is_admin) {
            echo "É admin\n";
        } else {
            $modulosClientes = $user->modules->where('slug', 'clientes');
            if ($modulosClientes->count() == 0) {
                echo "Módulo 'clientes' não encontrado nos módulos do usuário\n";
            }
        }
    }
}

echo "\n5. VERIFICAÇÃO DA TABELA PIVÔ:\n";
$moduleUser = DB::table('module_user')->get();
echo "Total de registros na tabela module_user: " . $moduleUser->count() . "\n";
foreach ($moduleUser as $record) {
    $user = User::find($record->user_id);
    $module = Module::find($record->module_id);
    echo "- Usuário: {$user->nome} -> Módulo: {$module->nome} (slug: {$module->slug})\n";
}

echo "\n=== FIM DO DEBUG ===\n"; 