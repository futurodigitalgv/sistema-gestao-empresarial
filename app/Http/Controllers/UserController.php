<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Credencial;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\Module;

class UserController extends Controller
{
    public function create()
    {
        $modules = Module::all();
        return view('users.create', compact('modules'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'usuario' => 'required|string|unique:users,usuario',
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'modules' => 'array',
        ]);

        $user = User::create([
            'usuario' => $request->usuario,
            'nome' => $request->nome,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'credencial_id' => auth()->user()->credencial_id,
        ]);

        $user->modules()->sync($request->modules ?? []);

        return redirect()->route('users.create')->with('success', 'Usuário cadastrado com sucesso!');
    }

    public function index()
    {
        $users = User::with('modules')
            ->where('credencial_id', auth()->user()->credencial_id)
            ->get();
        return view('users.index', compact('users'));
    }

    public function edit($id)
    {
        $user = User::with('modules')
            ->where('credencial_id', auth()->user()->credencial_id)
            ->findOrFail($id);
        $modules = Module::all();
        return view('users.edit', compact('user', 'modules'));
    }

    public function update(Request $request, $id)
    {
        $user = User::where('credencial_id', auth()->user()->credencial_id)
            ->findOrFail($id);
        
        $request->validate([
            'usuario' => 'required|string|unique:users,usuario,' . $id,
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6|confirmed',
            'modules' => 'array',
        ]);

        // Atualizar dados básicos
        $user->update([
            'usuario' => $request->usuario,
            'nome' => $request->nome,
            'email' => $request->email,
        ]);

        // Atualizar senha se fornecida
        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password)
            ]);
        }

        // Atualizar módulos
        $user->modules()->sync($request->modules ?? []);
        
        return redirect()->route('users.index')->with('success', 'Usuário atualizado com sucesso!');
    }

    public function destroy($id)
    {
        $user = User::where('credencial_id', auth()->user()->credencial_id)
            ->findOrFail($id);
        
        // Verificar se não está tentando excluir a si mesmo
        if ($user->id === auth()->id()) {
            return redirect()->route('users.index')->with('error', 'Você não pode excluir seu próprio usuário!');
        }
        
        // Verificar se não está tentando excluir um admin
        if ($user->is_admin) {
            return redirect()->route('users.index')->with('error', 'Não é possível excluir um usuário administrador!');
        }
        
        $user->modules()->detach(); // Remove todas as permissões
        $user->delete();
        
        return redirect()->route('users.index')->with('success', 'Usuário excluído com sucesso!');
    }
} 