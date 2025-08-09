<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produto;
use App\Models\Fornecedor;
use Picqer\Barcode\BarcodeGeneratorHTML;
use Picqer\Barcode\Renderers\DynamicHtmlRenderer;
use Picqer\Barcode\Types\TypeCode128;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ProdutoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $produtos = Produto::where('credencial_id', auth()->user()->credencial_id)->get();
        return view('produtos.index', compact('produtos'));
    }

    public function create()
    {
        $fornecedores = Fornecedor::where('credencial_id', auth()->user()->credencial_id)->get();
        return view('produtos.create', compact('fornecedores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:100',
            'codigo_barras' => 'nullable|string|max:100',
            'preco' => 'required|numeric|min:0',
            'preco_custo' => 'required|numeric|min:0',
            'comissao_percentual' => 'nullable|numeric|min:0|max:100',
            'fornecedor_id' => 'nullable|exists:fornecedors,id',
            'quantidade' => 'required|integer|min:0',
            'estoque_minimo' => 'required|integer|min:0',
            'ncm' => ['nullable', 'regex:/^\d{8}$/'],
            'cfop' => ['nullable', 'regex:/^\d{4}$/'],
            'unidade' => 'nullable|string|max:6',
        ], [
            'ncm.regex' => 'O NCM deve conter exatamente 8 dígitos numéricos.',
            'cfop.regex' => 'O CFOP deve conter exatamente 4 dígitos numéricos.',
        ]);
        $dados = $request->all();
        if (!empty($dados['ncm'])) {
            $dados['ncm'] = preg_replace('/\D/', '', $dados['ncm']);
        }
        if (!empty($dados['cfop'])) {
            $dados['cfop'] = preg_replace('/\D/', '', $dados['cfop']);
        }
        Produto::create([
            'credencial_id' => auth()->user()->credencial_id,
            'nome' => $dados['nome'],
            'codigo' => $dados['codigo'] ?? null,
            'codigo_barras' => $dados['codigo_barras'] ?? null,
            'preco' => $dados['preco'],
            'preco_custo' => $dados['preco_custo'],
            'comissao_percentual' => $dados['comissao_percentual'] ?? 0,
            'fornecedor_id' => $dados['fornecedor_id'] ?? null,
            'quantidade' => $dados['quantidade'],
            'estoque_minimo' => $dados['estoque_minimo'],
            'ncm' => $dados['ncm'],
            'cfop' => $dados['cfop'],
            'unidade' => $dados['unidade'] ?? null,
            'cest' => $dados['cest'] ?? null,
            'origem' => $dados['origem'] ?? null,
        ]);
        return redirect()->route('produtos.index')->with('success', 'Produto cadastrado com sucesso!');
    }

    public function edit($id)
    {
        $produto = Produto::where('credencial_id', auth()->user()->credencial_id)->findOrFail($id);
        $fornecedores = Fornecedor::where('credencial_id', auth()->user()->credencial_id)->get();
        return view('produtos.edit', compact('produto', 'fornecedores'));
    }

    public function update(Request $request, $id)
    {
        $produto = Produto::where('credencial_id', auth()->user()->credencial_id)->findOrFail($id);
        $request->validate([
            'nome' => 'required|string|max:255',
            'codigo' => 'nullable|string|max:100',
            'codigo_barras' => 'nullable|string|max:100',
            'preco' => 'required|numeric|min:0',
            'preco_custo' => 'required|numeric|min:0',
            'comissao_percentual' => 'nullable|numeric|min:0|max:100',
            'fornecedor_id' => 'nullable|exists:fornecedors,id',
            'quantidade' => 'required|integer|min:0',
            'estoque_minimo' => 'required|integer|min:0',
            'ncm' => ['nullable', 'regex:/^\d{8}$/'],
            'cfop' => ['nullable', 'regex:/^\d{4}$/'],
            'unidade' => 'nullable|string|max:6',
        ], [
            'ncm.regex' => 'O NCM deve conter exatamente 8 dígitos numéricos.',
            'cfop.regex' => 'O CFOP deve conter exatamente 4 dígitos numéricos.',
        ]);
        $dados = $request->all();
        if (!empty($dados['ncm'])) {
            $dados['ncm'] = preg_replace('/\D/', '', $dados['ncm']);
        }
        if (!empty($dados['cfop'])) {
            $dados['cfop'] = preg_replace('/\D/', '', $dados['cfop']);
        }
        $produto->update([
            'nome' => $dados['nome'],
            'codigo' => $dados['codigo'] ?? null,
            'codigo_barras' => $dados['codigo_barras'] ?? null,
            'preco' => $dados['preco'],
            'preco_custo' => $dados['preco_custo'],
            'comissao_percentual' => $dados['comissao_percentual'] ?? 0,
            'fornecedor_id' => $dados['fornecedor_id'] ?? null,
            'quantidade' => $dados['quantidade'],
            'estoque_minimo' => $dados['estoque_minimo'],
            'ncm' => $dados['ncm'],
            'cfop' => $dados['cfop'],
            'unidade' => $dados['unidade'] ?? null,
            'cest' => $dados['cest'] ?? null,
            'origem' => $dados['origem'] ?? null,
        ]);
        return redirect()->route('produtos.index')->with('success', 'Produto atualizado com sucesso!');
    }

    public function destroy($id)
    {
        $produto = Produto::where('credencial_id', auth()->user()->credencial_id)->findOrFail($id);
        $produto->delete();
        return response()->json(['success' => true]);
    }

    public function adicionarEstoque(Request $request)
    {
        $request->validate([
            'produto_id' => 'required|exists:produtos,id',
            'quantidade_entrada' => 'required|integer|min:1'
        ]);

        $produto = Produto::where('credencial_id', auth()->user()->credencial_id)->findOrFail($request->produto_id);
        
        $novaQuantidade = $produto->quantidade + $request->quantidade_entrada;
        $produto->update(['quantidade' => $novaQuantidade]);

        return response()->json([
            'success' => true,
            'produto_id' => $produto->id,
            'nova_quantidade' => $novaQuantidade,
            'message' => 'Estoque atualizado com sucesso!'
        ]);
    }

    public function consultarNFe(Request $request)
    {
        $request->validate([
            'chave_nfe' => 'required|string|size:44'
        ]);

        try {
            // URL do microserviço
            $microservicoUrl = env('MICROSERVICO_NFE_URL', 'https://31.97.245.161');
            
            Log::info('Consultando NFe', [
                'chave_nfe' => $request->chave_nfe,
                'microservico_url' => $microservicoUrl
            ]);
            
            // Consultar NFe no microserviço
            $response = Http::timeout(30)->post($microservicoUrl . '/api/nfe/consultar-chave', [
                'chave_nfe' => $request->chave_nfe
            ]);
            
            Log::info('Resposta do microserviço', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);
            
            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['success']) && $data['success']) {
                    return response()->json([
                        'success' => true,
                        'produtos' => $data['produtos'] ?? []
                    ]);
                } else {
                    $message = $data['message'] ?? 'Erro ao consultar NFe';
                    Log::warning('Erro na consulta NFe', ['message' => $message]);
                    
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ]);
                }
            } else {
                $errorMessage = 'Erro de comunicação com o microserviço. Status: ' . $response->status();
                Log::error('Erro HTTP na consulta NFe', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ]);
            }
            
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('Erro de conexão com microserviço', [
                'message' => $e->getMessage(),
                'chave_nfe' => $request->chave_nfe
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erro de conexão com o microserviço. Verifique se o serviço está online.'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erro ao consultar NFe', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'chave_nfe' => $request->chave_nfe
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor: ' . $e->getMessage()
            ]);
        }
    }

    public function entrarProdutoNFe(Request $request)
    {
        $request->validate([
            'produto.nome' => 'required|string',
            'produto.quantidade' => 'required|numeric|min:1',
            'produto.preco_unitario' => 'required|numeric|min:0',
            'produto.ncm' => 'nullable|string',
            'produto.cfop' => 'nullable|string',
            'produto.unidade' => 'nullable|string',
            'produto.codigo' => 'nullable|string',
            'produto.codigo_barras' => 'nullable|string'
        ]);

        $dadosProduto = $request->produto;
        
        // Verificar se o produto já existe (por código ou código de barras)
        $produtoExistente = null;
        
        if (!empty($dadosProduto['codigo'])) {
            $produtoExistente = Produto::where('credencial_id', auth()->user()->credencial_id)
                ->where('codigo', $dadosProduto['codigo'])
                ->first();
        }
        
        if (!$produtoExistente && !empty($dadosProduto['codigo_barras'])) {
            $produtoExistente = Produto::where('credencial_id', auth()->user()->credencial_id)
                ->where('codigo_barras', $dadosProduto['codigo_barras'])
                ->first();
        }

        if ($produtoExistente) {
            // Produto existe - apenas adicionar estoque
            $novaQuantidade = $produtoExistente->quantidade + $dadosProduto['quantidade'];
            $produtoExistente->update(['quantidade' => $novaQuantidade]);
            
            return response()->json([
                'success' => true,
                'produto_existente' => true,
                'produto_id' => $produtoExistente->id,
                'nova_quantidade' => $novaQuantidade,
                'message' => 'Estoque atualizado com sucesso!'
            ]);
        } else {
            // Produto não existe - criar novo
            $novoProduto = Produto::create([
                'credencial_id' => auth()->user()->credencial_id,
                'nome' => $dadosProduto['nome'],
                'codigo' => $dadosProduto['codigo'] ?? null,
                'codigo_barras' => $dadosProduto['codigo_barras'] ?? null,
                'preco' => $dadosProduto['preco_unitario'],
                'preco_custo' => $dadosProduto['preco_unitario'], // Usar preço da NFe como custo
                'comissao_percentual' => 0, // Definir comissão padrão
                'quantidade' => $dadosProduto['quantidade'],
                'estoque_minimo' => 0,
                'ncm' => $dadosProduto['ncm'] ?? null,
                'cfop' => $dadosProduto['cfop'] ?? null,
                'unidade' => $dadosProduto['unidade'] ?? null,
                'cest' => null,
                'origem' => null
            ]);
            
            return response()->json([
                'success' => true,
                'produto_existente' => false,
                'produto_id' => $novoProduto->id,
                'message' => 'Produto criado e estoque adicionado com sucesso!'
            ]);
        }
    }

    public function entrarTodosProdutosNFe(Request $request)
    {
        $request->validate([
            'produtos' => 'required|array|min:1',
            'produtos.*.nome' => 'required|string',
            'produtos.*.quantidade' => 'required|numeric|min:1',
            'produtos.*.preco_unitario' => 'required|numeric|min:0'
        ]);

        $produtosProcessados = [];
        $erros = [];

        foreach ($request->produtos as $dadosProduto) {
            try {
                // Verificar se o produto já existe
                $produtoExistente = null;
                
                if (!empty($dadosProduto['codigo'])) {
                    $produtoExistente = Produto::where('credencial_id', auth()->user()->credencial_id)
                        ->where('codigo', $dadosProduto['codigo'])
                        ->first();
                }
                
                if (!$produtoExistente && !empty($dadosProduto['codigo_barras'])) {
                    $produtoExistente = Produto::where('credencial_id', auth()->user()->credencial_id)
                        ->where('codigo_barras', $dadosProduto['codigo_barras'])
                        ->first();
                }

                if ($produtoExistente) {
                    // Adicionar estoque
                    $novaQuantidade = $produtoExistente->quantidade + $dadosProduto['quantidade'];
                    $produtoExistente->update(['quantidade' => $novaQuantidade]);
                    $produtosProcessados[] = $produtoExistente->nome;
                } else {
                    // Criar novo produto
                    $novoProduto = Produto::create([
                        'credencial_id' => auth()->user()->credencial_id,
                        'nome' => $dadosProduto['nome'],
                        'codigo' => $dadosProduto['codigo'] ?? null,
                        'codigo_barras' => $dadosProduto['codigo_barras'] ?? null,
                        'preco' => $dadosProduto['preco_unitario'],
                        'preco_custo' => $dadosProduto['preco_unitario'],
                        'comissao_percentual' => 0,
                        'quantidade' => $dadosProduto['quantidade'],
                        'estoque_minimo' => 0,
                        'ncm' => $dadosProduto['ncm'] ?? null,
                        'cfop' => $dadosProduto['cfop'] ?? null,
                        'unidade' => $dadosProduto['unidade'] ?? null,
                        'cest' => null,
                        'origem' => null
                    ]);
                    $produtosProcessados[] = $novoProduto->nome;
                }
            } catch (\Exception $e) {
                $erros[] = "Erro ao processar produto '{$dadosProduto['nome']}': " . $e->getMessage();
            }
        }

        if (empty($erros)) {
            return response()->json([
                'success' => true,
                'message' => count($produtosProcessados) . ' produtos processados com sucesso!',
                'produtos_processados' => $produtosProcessados
            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Alguns produtos não puderam ser processados',
                'erros' => $erros,
                'produtos_processados' => $produtosProcessados
            ]);
        }
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        
        // Se a query estiver vazia ou for muito pequena, retornar array vazio
        if (empty($query) || strlen(trim($query)) < 3) {
            return response()->json([]);
        }
        
        $produtos = Produto::where('credencial_id', auth()->user()->credencial_id)
            ->where(function($q) use ($query) {
                $q->where('nome', 'like', "%$query%")
                  ->orWhere('codigo', 'like', "%$query%")
                  ->orWhere('codigo_barras', 'like', "%$query%");
            })
            ->select('id', 'nome', 'codigo', 'preco', 'quantidade')
            ->limit(10)
            ->get();
            
        // Garantir que o preço seja um número
        $produtos = $produtos->map(function($produto) {
            $produto->preco = (float) $produto->preco;
            return $produto;
        });
        
        return response()->json($produtos);
    }

    public function gerarEtiquetas(Request $request)
    {
        $produtosParaEtiqueta = Produto::whereIn('id', $request->input('produto_ids'))->get();

        $barcodeRenderer = new DynamicHtmlRenderer();

        $dadosEtiquetas = $produtosParaEtiqueta->map(function ($produto) use ($barcodeRenderer) {
            $barcode = (new TypeCode128())->getBarcode($produto->codigo_barras);

            return (object) [
                'nome' => $produto->nome,
                'codeToUse' => $produto->codigo,
                'preco' => $produto->preco,
                'barcodeHtml' => $barcodeRenderer->render($barcode),
            ];
        });

        return view('etiquetas.multiples', ['produtos' => $dadosEtiquetas]);
    }
}
