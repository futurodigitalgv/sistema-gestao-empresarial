<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Fornecedor;

class FornecedorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (!$this->isAdmin() && !auth()->user()->modules->contains('slug', 'fornecedores')) {
            abort(403, 'Você não tem permissão para acessar este módulo.');
        }
        $fornecedores = Fornecedor::where('credencial_id', auth()->user()->credencial_id)->get();
        return view('fornecedores.index', compact('fornecedores'));
    }

    public function create()
    {
        if (!$this->isAdmin() && !auth()->user()->modules->contains('slug', 'fornecedores')) {
            abort(403, 'Você não tem permissão para acessar este módulo.');
        }
        return view('fornecedores.create');
    }

    public function store(Request $request)
    {
        if (!$this->isAdmin() && !auth()->user()->modules->contains('slug', 'fornecedores')) {
            abort(403, 'Você não tem permissão para acessar este módulo.');
        }

        Fornecedor::create(array_merge($request->all(), ['credencial_id' => auth()->user()->credencial_id]));

        return redirect()->route('fornecedores.index')->with('success', 'Fornecedor cadastrado com sucesso!');
    }

    public function edit(Fornecedor $fornecedore)
    {
        $fornecedor = $fornecedore;
        if ($fornecedor->credencial_id != auth()->user()->credencial_id) {
            abort(403, 'Acesso não autorizado.');
        }
        return view('fornecedores.edit', compact('fornecedor'));
    }

    public function update(Request $request, Fornecedor $fornecedore)
    {
        $fornecedor = $fornecedore;
        if ($fornecedor->credencial_id != auth()->user()->credencial_id) {
            abort(403, 'Acesso não autorizado.');
        }
        $fornecedor->update($request->all());
        return redirect()->route('fornecedores.index')->with('success', 'Fornecedor atualizado com sucesso!');
    }

    public function destroy(Fornecedor $fornecedore)
    {
        $fornecedor = $fornecedore;
        if ($fornecedor->credencial_id != auth()->user()->credencial_id) {
            abort(403, 'Acesso não autorizado.');
        }
        $fornecedor->delete();
        return redirect()->route('fornecedores.index')->with('success', 'Fornecedor excluído com sucesso!');
    }

    protected function isAdmin()
    {
        return auth()->user()->is_admin;
    }
} 