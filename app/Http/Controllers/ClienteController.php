<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Module;

class ClienteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $clientes = Cliente::where('credencial_id', Auth::user()->credencial_id)->get();
        return view('clientes.index', compact('clientes'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        if (!$user->is_admin && !$user->modules->contains('slug', 'clientes') && !$user->modules->contains('slug', 'vendas') && !$user->modules->contains('slug', 'ordens')) {
            return response()->json(['success' => false, 'message' => 'Acesso não autorizado para cadastrar clientes.'], 403);
        }

        $request->validate([
            'nome' => 'required|string|max:255',
            'cpf_cnpj' => 'nullable|string|max:255',
            'ie' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'telefone' => 'nullable|string|max:255',
            'endereco' => 'nullable|string|max:255',
            'numero' => 'nullable|string|max:255',
            'complemento' => 'nullable|string|max:255',
            'bairro' => 'nullable|string|max:255',
            'cidade' => 'nullable|string|max:255',
            'estado' => 'nullable|string|max:255',
            'cep' => 'nullable|string|max:255',
            'observacoes' => 'nullable|string',
        ]);

        // Normaliza o campo cpf_cnpj para remover qualquer máscara
        $dados = $request->all();
        if (!empty($dados['cpf_cnpj'])) {
            $dados['cpf_cnpj'] = preg_replace('/\D/', '', $dados['cpf_cnpj']);
        }
        $cliente = Cliente::create(array_merge($dados, [
            'credencial_id' => Auth::user()->credencial_id
        ]));

        return response()->json([
            'success' => true, 
            'message' => 'Cliente cadastrado com sucesso!', 
            'id' => $cliente->id,
            'nome' => $cliente->nome,
            'cliente' => $cliente
        ]);
    }

    public function search(Request $request)
    {
        if (!auth()->user()->is_admin && !auth()->user()->modules->contains('slug', 'vendas') && !auth()->user()->modules->contains('slug', 'clientes')) {
            return response()->json(['success' => false, 'message' => 'Acesso não autorizado.'], 403);
        }

        $query = $request->input('query');

        $clientes = Cliente::where('credencial_id', Auth::user()->credencial_id)
                            ->where(function($q) use ($query) {
                                $q->where('nome', 'like', '%' . $query . '%')
                                  ->orWhere('cpf_cnpj', 'like', '%' . $query . '%');
                            })
                            ->limit(10)
                            ->get();

        return response()->json($clientes);
    }

    public function edit(Cliente $cliente)
    {
        if ($cliente->credencial_id !== Auth::user()->credencial_id) {
            abort(403, 'Você não tem permissão para editar este cliente.');
        }
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        if ($cliente->credencial_id !== Auth::user()->credencial_id) {
            abort(403, 'Você não tem permissão para atualizar este cliente.');
        }

        $request->validate([
            'nome' => 'required|string|max:255',
            'cpf_cnpj' => 'nullable|string|max:255',
            'ie' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'telefone' => 'nullable|string|max:255',
            'endereco' => 'nullable|string|max:255',
            'numero' => 'nullable|string|max:255',
            'complemento' => 'nullable|string|max:255',
            'bairro' => 'nullable|string|max:255',
            'cidade' => 'nullable|string|max:255',
            'estado' => 'nullable|string|max:255',
            'cep' => 'nullable|string|max:255',
            'observacoes' => 'nullable|string',
        ]);

        // Normaliza o campo cpf_cnpj para remover qualquer máscara
        $dados = $request->all();
        if (!empty($dados['cpf_cnpj'])) {
            $dados['cpf_cnpj'] = preg_replace('/\D/', '', $dados['cpf_cnpj']);
        }
        $cliente->update($dados);

        return redirect()->route('clientes.index')->with('success', 'Cliente atualizado com sucesso!');
    }

    public function destroy(Cliente $cliente)
    {
        if ($cliente->credencial_id !== Auth::user()->credencial_id) {
            abort(403, 'Você não tem permissão para excluir este cliente.');
        }

        $cliente->delete();

        return redirect()->route('clientes.index')->with('success', 'Cliente excluído com sucesso!');
    }

    public function allJson()
    {
        $clientes = Cliente::where('credencial_id', Auth::user()->credencial_id)->get();
        return response()->json($clientes);
    }
}
