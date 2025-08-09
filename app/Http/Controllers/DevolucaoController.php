<?php

namespace App\Http\Controllers;

use App\Models\Devolucao;
use App\Models\DevolucaoItem;
use App\Models\Venda;
use App\Models\Cliente;
use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DevolucaoController extends Controller
{
    public function __construct()
    {
        \Log::info('DevolucaoController constructor chamado');
        
        $this->middleware('auth');
        
        \Log::info('Middleware auth aplicado ao DevolucaoController');
        
        // Temporariamente removido o middleware de permissão para debug
        // $this->middleware(function ($request, $next) {
        //     if (!auth()->user()->is_admin && !auth()->user()->modules->contains('slug', 'devolucoes')) {
        //         abort(403, 'Você não tem permissão para acessar este módulo.');
        //     }
        //     return $next($request);
        // }, ['except' => ['searchVendasByNFe']]);
    }

    public function index()
    {
        $devolucoes = Devolucao::with(['cliente', 'venda'])
            ->where('credencial_id', Auth::user()->credencial_id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('devolucoes.index', compact('devolucoes'));
    }

    public function create()
    {
        $vendas = Venda::with(['cliente', 'itens.produto'])
            ->where('credencial_id', Auth::user()->credencial_id)
            ->where('status', 'concluida')
            ->where('nfe_emitida', true)
            ->whereNotNull('nfe_chave')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('devolucoes.create', compact('vendas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'venda_id' => 'required|exists:vendas,id',
            'cliente_id' => 'required|exists:clientes,id',
            'data_devolucao' => 'required|date',
            'tipo' => 'required|in:devolucao,troca,estorno',
            'motivo' => 'required|string|max:1000',
            'observacoes' => 'nullable|string|max:1000',
            'gerar_nfe' => 'boolean',
            'itens' => 'required|array|min:1',
            'itens.*.produto_id' => 'required|exists:produtos,id',
            'itens.*.quantidade' => 'required|integer|min:1',
            'itens.*.motivo_item' => 'required|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            $devolucao = Devolucao::create([
                'venda_id' => $request->venda_id,
                'cliente_id' => $request->cliente_id,
                'credencial_id' => Auth::user()->credencial_id,
                'data_devolucao' => $request->data_devolucao,
                'tipo' => $request->tipo,
                'motivo' => $request->motivo,
                'observacoes' => $request->observacoes,
                'gerar_nfe' => $request->gerar_nfe ?? false,
                'status' => 'pendente',
                'valor_total' => 0,
            ]);

            $valorTotal = 0;

            foreach ($request->itens as $item) {
                $produto = Produto::find($item['produto_id']);
                
                if (!$produto) {
                    throw new \Exception("Produto com ID {$item['produto_id']} não encontrado.");
                }
                
                $valorUnitario = $produto->preco_venda ?? 0;
                $valorItem = $valorUnitario * $item['quantidade'];

                DevolucaoItem::create([
                    'devolucao_id' => $devolucao->id,
                    'produto_id' => $item['produto_id'],
                    'venda_item_id' => $item['venda_item_id'] ?? null,
                    'quantidade' => $item['quantidade'],
                    'valor_unitario' => $valorUnitario,
                    'valor_total' => $valorItem,
                    'motivo_item' => $item['motivo_item'],
                    'observacoes_item' => $item['observacoes_item'] ?? null,
                ]);

                $valorTotal += $valorItem;
            }

            $devolucao->update(['valor_total' => $valorTotal]);

            DB::commit();

            Log::info('Devolução criada com sucesso', [
                'devolucao_id' => $devolucao->id,
                'venda_id' => $request->venda_id,
                'cliente_id' => $request->cliente_id,
                'valor_total' => $valorTotal
            ]);

            return redirect()->route('devolucoes.index')
                ->with('success', 'Devolução registrada com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erro ao criar devolução', [
                'error' => $e->getMessage(),
                'request' => $request->all()
            ]);

            return back()->withInput()
                ->with('error', 'Erro ao registrar devolução: ' . $e->getMessage());
        }
    }

    public function show(Devolucao $devolucao)
    {
        if ($devolucao->credencial_id !== Auth::user()->credencial_id) {
            abort(403, 'Você não tem permissão para visualizar esta devolução.');
        }

        $devolucao->load(['cliente', 'venda', 'itens.produto']);

        return view('devolucoes.show', compact('devolucao'));
    }

    public function edit(Devolucao $devolucao)
    {
        if ($devolucao->credencial_id !== Auth::user()->credencial_id) {
            abort(403, 'Você não tem permissão para editar esta devolução.');
        }

        if ($devolucao->status !== 'pendente') {
            return redirect()->route('devolucoes.index')
                ->with('error', 'Apenas devoluções pendentes podem ser editadas.');
        }

        $vendas = Venda::with(['cliente', 'itens.produto'])
            ->where('credencial_id', Auth::user()->credencial_id)
            ->where('status', 'concluida')
            ->orderBy('created_at', 'desc')
            ->get();

        $devolucao->load(['itens.produto']);

        return view('devolucoes.edit', compact('devolucao', 'vendas'));
    }

    public function update(Request $request, Devolucao $devolucao)
    {
        if ($devolucao->credencial_id !== Auth::user()->credencial_id) {
            abort(403, 'Você não tem permissão para atualizar esta devolução.');
        }

        if ($devolucao->status !== 'pendente') {
            return redirect()->route('devolucoes.index')
                ->with('error', 'Apenas devoluções pendentes podem ser editadas.');
        }

        $request->validate([
            'data_devolucao' => 'required|date',
            'tipo' => 'required|in:devolucao,troca,estorno',
            'motivo' => 'required|string|max:1000',
            'observacoes' => 'nullable|string|max:1000',
            'gerar_nfe' => 'boolean',
            'itens' => 'required|array|min:1',
            'itens.*.produto_id' => 'required|exists:produtos,id',
            'itens.*.quantidade' => 'required|integer|min:1',
            'itens.*.motivo_item' => 'required|string|max:500',
        ]);

        try {
            DB::beginTransaction();

            // Remove itens existentes
            $devolucao->itens()->delete();

            // Atualiza dados da devolução
            $devolucao->update([
                'data_devolucao' => $request->data_devolucao,
                'tipo' => $request->tipo,
                'motivo' => $request->motivo,
                'observacoes' => $request->observacoes,
                'gerar_nfe' => $request->gerar_nfe ?? false,
            ]);

            $valorTotal = 0;

            // Cria novos itens
            foreach ($request->itens as $item) {
                $produto = Produto::find($item['produto_id']);
                $valorUnitario = $produto->preco_venda;
                $valorItem = $valorUnitario * $item['quantidade'];

                DevolucaoItem::create([
                    'devolucao_id' => $devolucao->id,
                    'produto_id' => $item['produto_id'],
                    'venda_item_id' => $item['venda_item_id'] ?? null,
                    'quantidade' => $item['quantidade'],
                    'valor_unitario' => $valorUnitario,
                    'valor_total' => $valorItem,
                    'motivo_item' => $item['motivo_item'],
                    'observacoes_item' => $item['observacoes_item'] ?? null,
                ]);

                $valorTotal += $valorItem;
            }

            $devolucao->update(['valor_total' => $valorTotal]);

            DB::commit();

            Log::info('Devolução atualizada com sucesso', [
                'devolucao_id' => $devolucao->id,
                'valor_total' => $valorTotal
            ]);

            return redirect()->route('devolucoes.index')
                ->with('success', 'Devolução atualizada com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erro ao atualizar devolução', [
                'error' => $e->getMessage(),
                'devolucao_id' => $devolucao->id
            ]);

            return back()->withInput()
                ->with('error', 'Erro ao atualizar devolução: ' . $e->getMessage());
        }
    }

    public function destroy(Devolucao $devolucao)
    {
        if ($devolucao->credencial_id !== Auth::user()->credencial_id) {
            abort(403, 'Você não tem permissão para excluir esta devolução.');
        }

        if ($devolucao->status !== 'pendente') {
            return redirect()->route('devolucoes.index')
                ->with('error', 'Apenas devoluções pendentes podem ser excluídas.');
        }

        try {
            DB::beginTransaction();

            // Reverte ajustes de estoque se houver
            foreach ($devolucao->itens as $item) {
                if ($item->estoque_ajustado) {
                    $item->reverterAjusteEstoque();
                }
            }

            $devolucao->delete();

            DB::commit();

            Log::info('Devolução excluída com sucesso', [
                'devolucao_id' => $devolucao->id
            ]);

            return redirect()->route('devolucoes.index')
                ->with('success', 'Devolução excluída com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erro ao excluir devolução', [
                'error' => $e->getMessage(),
                'devolucao_id' => $devolucao->id
            ]);

            return back()->with('error', 'Erro ao excluir devolução: ' . $e->getMessage());
        }
    }

    public function aprovar(Devolucao $devolucao)
    {
        if ($devolucao->credencial_id !== Auth::user()->credencial_id) {
            abort(403, 'Você não tem permissão para aprovar esta devolução.');
        }

        if ($devolucao->status !== 'pendente') {
            return back()->with('error', 'Apenas devoluções pendentes podem ser aprovadas.');
        }

        try {
            DB::beginTransaction();

            // Ajusta estoque para todos os itens
            foreach ($devolucao->itens as $item) {
                $item->ajustarEstoque();
            }

            $devolucao->update(['status' => 'aprovada']);

            // Emite NFe de devolução se solicitado
            if ($devolucao->gerar_nfe) {
                try {
                    $resultado = $this->emitirNFeDevolucao($devolucao);
                    
                    if ($resultado['success']) {
                        $devolucao->update([
                            'nfe_status' => 'emitida',
                            'nfe_numero' => $resultado['numero'] ?? null,
                            'nfe_chave' => $resultado['chave'] ?? null
                        ]);
                        
                        Log::info('NFe de devolução emitida com sucesso', [
                            'devolucao_id' => $devolucao->id,
                            'nfe_numero' => $resultado['numero'] ?? null,
                            'nfe_chave' => $resultado['chave'] ?? null
                        ]);
                    } else {
                        $devolucao->update(['nfe_status' => 'pendente']);
                        
                        Log::warning('Erro ao emitir NFe de devolução', [
                            'devolucao_id' => $devolucao->id,
                            'erro' => $resultado['message'] ?? 'Erro desconhecido'
                        ]);
                    }
                } catch (\Exception $e) {
                    $devolucao->update(['nfe_status' => 'pendente']);
                    
                    Log::error('Exceção ao emitir NFe de devolução', [
                        'devolucao_id' => $devolucao->id,
                        'erro' => $e->getMessage()
                    ]);
                }
            }

            DB::commit();

            Log::info('Devolução aprovada com sucesso', [
                'devolucao_id' => $devolucao->id,
                'nfe_solicitada' => $devolucao->gerar_nfe
            ]);

            $mensagem = 'Devolução aprovada e estoque ajustado!';
            if ($devolucao->gerar_nfe && $devolucao->nfe_status === 'emitida') {
                $mensagem .= ' NFe de devolução emitida com sucesso!';
            } elseif ($devolucao->gerar_nfe && $devolucao->nfe_status === 'pendente') {
                $mensagem .= ' NFe de devolução será processada em breve.';
            }

            return back()->with('success', $mensagem);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erro ao aprovar devolução', [
                'error' => $e->getMessage(),
                'devolucao_id' => $devolucao->id
            ]);

            return back()->with('error', 'Erro ao aprovar devolução: ' . $e->getMessage());
        }
    }

    public function rejeitar(Devolucao $devolucao)
    {
        if ($devolucao->credencial_id !== Auth::user()->credencial_id) {
            abort(403, 'Você não tem permissão para rejeitar esta devolução.');
        }

        if ($devolucao->status !== 'pendente') {
            return back()->with('error', 'Apenas devoluções pendentes podem ser rejeitadas.');
        }

        try {
            $devolucao->update(['status' => 'rejeitada']);

            Log::info('Devolução rejeitada', [
                'devolucao_id' => $devolucao->id
            ]);

            return back()->with('success', 'Devolução rejeitada!');

        } catch (\Exception $e) {
            Log::error('Erro ao rejeitar devolução', [
                'error' => $e->getMessage(),
                'devolucao_id' => $devolucao->id
            ]);

            return back()->with('error', 'Erro ao rejeitar devolução: ' . $e->getMessage());
        }
    }

    public function getVendaItens($vendaId)
    {
        $venda = Venda::with(['itens.produto'])
            ->where('id', $vendaId)
            ->where('credencial_id', Auth::user()->credencial_id)
            ->first();

        if (!$venda) {
            return response()->json(['error' => 'Venda não encontrada'], 404);
        }

        return response()->json([
            'venda' => $venda,
            'itens' => $venda->itens->map(function ($item) {
                return [
                    'id' => $item->id,
                    'produto_id' => $item->produto_id,
                    'produto_nome' => $item->produto->nome,
                    'quantidade' => $item->quantidade,
                    'valor_unitario' => $item->valor_unitario,
                    'valor_total' => $item->valor_total,
                    'quantidade_disponivel' => $item->quantidade // Quantidade disponível para devolução
                ];
            })
        ]);
    }

    public function searchVendasByNFe(Request $request)
    {
        \Log::info('=== INÍCIO searchVendasByNFe ===');
        \Log::info('Request recebida', [
            'method' => $request->method(),
            'url' => $request->url(),
            'query' => $request->input('query'),
            'headers' => $request->headers->all()
        ]);

        \Log::info('Verificando autenticação', [
            'auth_check' => auth()->check(),
            'user_id' => auth()->id(),
            'user_credencial_id' => auth()->user()->credencial_id ?? null
        ]);

        if (!auth()->check()) {
            \Log::error('Usuário não autenticado');
            return response()->json(['error' => 'Não autenticado'], 401);
        }

        $query = $request->input('query');
        \Log::info('Query recebida', ['query' => $query]);
        
        if (empty($query)) {
            \Log::info('Query vazia, retornando array vazio');
            return response()->json([]);
        }

        try {
            \Log::info('Iniciando busca no banco de dados');
            
            $vendas = Venda::with(['cliente'])
                ->where('credencial_id', Auth::user()->credencial_id)
                ->whereIn('status', ['concluida', 'pendente'])
                ->where('nfe_emitida', true)
                ->whereNotNull('nfe_chave')
                ->where(function($q) use ($query) {
                    $q->where('nfe_chave', 'like', '%' . $query . '%')
                      ->orWhereRaw('SUBSTRING(nfe_chave, 26, 9) = ?', [$query])
                      ->orWhere('id', 'like', '%' . $query . '%')
                      ->orWhereHas('cliente', function($clienteQuery) use ($query) {
                          $clienteQuery->where('nome', 'like', '%' . $query . '%');
                      });
                })
                ->limit(10)
                ->get();

            \Log::info('Busca concluída', [
                'total_vendas_encontradas' => $vendas->count(),
                'credencial_id_filtro' => Auth::user()->credencial_id,
                'query_buscada' => $query,
                'vendas_encontradas' => $vendas->map(function($v) {
                    return [
                        'id' => $v->id,
                        'nfe_chave' => $v->nfe_chave,
                        'status' => $v->status
                    ];
                })
            ]);

            $resultado = $vendas->map(function ($venda) {
                return [
                    'id' => $venda->id,
                    'cliente_id' => $venda->cliente_id,
                    'nfe_chave' => $venda->nfe_chave,
                    'cliente_nome' => $venda->cliente->nome,
                    'data_venda' => $venda->created_at->format('d/m/Y'),
                    'valor_total' => $venda->valor_total,
                    'text' => "NFe: {$venda->nfe_chave} - {$venda->cliente->nome} ({$venda->created_at->format('d/m/Y')})"
                ];
            });

            \Log::info('=== FIM searchVendasByNFe - SUCESSO ===');
            return response()->json($resultado);

        } catch (\Exception $e) {
            \Log::error('Erro na busca de vendas', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json(['error' => 'Erro interno do servidor'], 500);
        }
    }

    /**
     * Emite NFe de devolução
     */
    private function emitirNFeDevolucao(Devolucao $devolucao)
    {
        try {
            // Carrega relacionamentos necessários
            $devolucao->load(['cliente', 'venda', 'itens.produto']);
            
            // Prepara dados para emissão da NFe
            $dados = [
                'tipo' => 'devolucao',
                'cliente' => [
                    'nome' => $devolucao->cliente->nome,
                    'cpf_cnpj' => $devolucao->cliente->cpf_cnpj,
                    'endereco' => $devolucao->cliente->endereco,
                    'cidade' => $devolucao->cliente->cidade,
                    'estado' => $devolucao->cliente->estado,
                    'cep' => $devolucao->cliente->cep,
                ],
                'itens' => $devolucao->itens->map(function ($item) {
                    return [
                        'produto_id' => $item->produto_id,
                        'descricao' => $item->produto->nome,
                        'quantidade' => $item->quantidade,
                        'valor_unitario' => $item->valor_unitario,
                        'valor_total' => $item->valor_total,
                        'ncm' => $item->produto->ncm ?? '00000000',
                        'cfop' => '1202', // CFOP para devolução de mercadoria
                        'unidade' => $item->produto->unidade ?? 'UN',
                    ];
                })->toArray(),
                'valor_total' => $devolucao->valor_total,
                'motivo' => $devolucao->motivo,
                'nfe_original' => $devolucao->venda->nfe_chave ?? null,
            ];

            // Chama o microserviço de NFe
            $nfeService = new \App\Services\NFeService();
            $resultado = $nfeService->emitirNFe($dados);

            return $resultado;

        } catch (\Exception $e) {
            Log::error('Erro ao emitir NFe de devolução', [
                'devolucao_id' => $devolucao->id,
                'erro' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'message' => 'Erro ao emitir NFe de devolução: ' . $e->getMessage()
            ];
        }
    }
}
