<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venda;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Parcela;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Log;

class RelatorioController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        if (!$this->isAdmin() && !auth()->user()->modules->contains('slug', 'relatorios')) {
            abort(403, 'Você não tem permissão para acessar este módulo.');
        }
        return view('relatorios.index');
    }

    public function vendas(Request $request)
    {
        $data_inicial = $request->input('data_inicial');
        $data_final = $request->input('data_final');
        $query = Venda::with(['itens.produto', 'user'])
            ->where('credencial_id', Auth::user()->credencial_id)
            ->where('tipo', 'venda')
            ->where('status', '!=', 'cancelado'); // Excluir vendas canceladas
        if ($data_inicial) {
            $query->whereDate('created_at', '>=', $data_inicial);
        }
        if ($data_final) {
            $query->whereDate('created_at', '<=', $data_final);
        }
        $vendas = $query->orderBy('created_at', 'desc')->get();
        return view('relatorios.vendas', compact('vendas', 'data_inicial', 'data_final'));
    }

    public function porCliente(Request $request)
    {
        $data_inicial = $request->input('data_inicial');
        $data_final = $request->input('data_final');
        $cliente_id = $request->input('cliente_id');
        $cliente = null;
        $vendas = collect();
        $ordens = collect();
        if ($cliente_id) {
            $cliente = \App\Models\Cliente::where('credencial_id', Auth::user()->credencial_id)->find($cliente_id);
            if ($cliente) {
                $vendas = \App\Models\Venda::with(['itens.produto'])
                    ->where('credencial_id', Auth::user()->credencial_id)
                    ->where('cliente_id', $cliente_id)
                    ->where('tipo', 'venda')
                    ->where('status', '!=', 'cancelado') // Excluir vendas canceladas
                    ->when($data_inicial, fn($q) => $q->whereDate('created_at', '>=', $data_inicial))
                    ->when($data_final, fn($q) => $q->whereDate('created_at', '<=', $data_final))
                    ->get();
                $ordens = \App\Models\OrdemServico::where('cliente_id', $cliente_id)
                    ->when($data_inicial, fn($q) => $q->whereDate('created_at', '>=', $data_inicial))
                    ->when($data_final, fn($q) => $q->whereDate('created_at', '<=', $data_final))
                    ->get();
            }
        }
        return view('relatorios.por_cliente', compact('cliente', 'vendas', 'ordens', 'data_inicial', 'data_final', 'cliente_id'));
    }

    public function balancoFinanceiro(Request $request)
    {
        $data_inicial = $request->input('data_inicial');
        $data_final = $request->input('data_final');
        // Vendas
        $vendas = \App\Models\Venda::with(['itens.produto'])
            ->where('credencial_id', Auth::user()->credencial_id)
            ->where('tipo', 'venda')
            ->where('status', '!=', 'cancelado') // Excluir vendas canceladas
            ->when($data_inicial, fn($q) => $q->whereDate('created_at', '>=', $data_inicial))
            ->when($data_final, fn($q) => $q->whereDate('created_at', '<=', $data_final))
            ->get();
        $brutoVendas = 0;
        $despesaVendas = 0;
        foreach ($vendas as $venda) {
            foreach ($venda->itens as $item) {
                $brutoVendas += $item->subtotal;
                $despesaVendas += ($item->produto->preco_custo ?? 0) * $item->quantidade;
            }
        }
        $lucroVendas = $brutoVendas - $despesaVendas;
        // Ordens de Serviço
        $ordens = \App\Models\OrdemServico::where(function($q) {
                $q->where('credencial_id', Auth::user()->credencial_id)
                  ->orWhereNull('credencial_id');
            })
            ->where('status', 'concluido')
            ->when($data_inicial, fn($q) => $q->whereDate('created_at', '>=', $data_inicial))
            ->when($data_final, fn($q) => $q->whereDate('created_at', '<=', $data_final))
            ->get();
        $brutoOS = $ordens->sum(function($os) {
            return floatval($os->orcamento);
        });
        $despesaOS = $ordens->sum(function($os) {
            return floatval($os->custos);
        });
        $lucroOS = $brutoOS - $despesaOS;
        // Totais
        $brutoTotal = $brutoVendas + $brutoOS;
        $despesaTotal = $despesaVendas + $despesaOS;
        $lucroTotal = $brutoTotal - $despesaTotal;
        return view('relatorios.balanco_financeiro', compact('data_inicial', 'data_final', 'brutoVendas', 'despesaVendas', 'lucroVendas', 'brutoOS', 'despesaOS', 'lucroOS', 'brutoTotal', 'despesaTotal', 'lucroTotal'));
    }

    public function vendasPdf(Request $request)
    {
        $data_inicial = $request->input('data_inicial');
        $data_final = $request->input('data_final');
        $query = \App\Models\Venda::with(['itens.produto', 'user'])
            ->where('credencial_id', Auth::user()->credencial_id)
            ->where('tipo', 'venda')
            ->where('status', '!=', 'cancelado'); // Excluir vendas canceladas
        if ($data_inicial) {
            $query->whereDate('created_at', '>=', $data_inicial);
        }
        if ($data_final) {
            $query->whereDate('created_at', '<=', $data_final);
        }
        $vendas = $query->orderBy('created_at', 'desc')->get();
        $pdf = Pdf::loadView('relatorios.pdf.vendas', compact('vendas', 'data_inicial', 'data_final'));
        return $pdf->stream('relatorio_vendas.pdf');
    }

    public function porClientePdf(Request $request)
    {
        $data_inicial = $request->input('data_inicial');
        $data_final = $request->input('data_final');
        $cliente_id = $request->input('cliente_id');
        $cliente = null;
        $vendas = collect();
        $ordens = collect();
        if ($cliente_id) {
            $cliente = \App\Models\Cliente::where('credencial_id', Auth::user()->credencial_id)->find($cliente_id);
            if ($cliente) {
                $vendas = \App\Models\Venda::with(['itens.produto'])
                    ->where('credencial_id', Auth::user()->credencial_id)
                    ->where('cliente_id', $cliente_id)
                    ->where('tipo', 'venda')
                    ->where('status', '!=', 'cancelado') // Excluir vendas canceladas
                    ->when($data_inicial, fn($q) => $q->whereDate('created_at', '>=', $data_inicial))
                    ->when($data_final, fn($q) => $q->whereDate('created_at', '<=', $data_final))
                    ->get();
                $ordens = \App\Models\OrdemServico::where('cliente_id', $cliente_id)
                    ->when($data_inicial, fn($q) => $q->whereDate('created_at', '>=', $data_inicial))
                    ->when($data_final, fn($q) => $q->whereDate('created_at', '<=', $data_final))
                    ->get();
            }
        }
        $pdf = Pdf::loadView('relatorios.pdf.por_cliente', compact('cliente', 'vendas', 'ordens', 'data_inicial', 'data_final', 'cliente_id'));
        return $pdf->stream('relatorio_por_cliente.pdf');
    }

    public function balancoFinanceiroPdf(Request $request)
    {
        $data_inicial = $request->input('data_inicial');
        $data_final = $request->input('data_final');
        $vendas = \App\Models\Venda::with(['itens.produto'])
            ->where('credencial_id', Auth::user()->credencial_id)
            ->where('tipo', 'venda')
            ->where('status', '!=', 'cancelado') // Excluir vendas canceladas
            ->when($data_inicial, fn($q) => $q->whereDate('created_at', '>=', $data_inicial))
            ->when($data_final, fn($q) => $q->whereDate('created_at', '<=', $data_final))
            ->get();
        $brutoVendas = 0;
        $despesaVendas = 0;
        foreach ($vendas as $venda) {
            foreach ($venda->itens as $item) {
                $brutoVendas += $item->subtotal;
                $despesaVendas += ($item->produto->preco_custo ?? 0) * $item->quantidade;
            }
        }
        $lucroVendas = $brutoVendas - $despesaVendas;
        $ordens = \App\Models\OrdemServico::where(function($q) {
                $q->where('credencial_id', Auth::user()->credencial_id)
                  ->orWhereNull('credencial_id');
            })
            ->where('status', 'concluido')
            ->when($data_inicial, fn($q) => $q->whereDate('created_at', '>=', $data_inicial))
            ->when($data_final, fn($q) => $q->whereDate('created_at', '<=', $data_final))
            ->get();
        $brutoOS = $ordens->sum(function($os) {
            return floatval($os->orcamento);
        });
        $despesaOS = $ordens->sum(function($os) {
            return floatval($os->custos);
        });
        $lucroOS = $brutoOS - $despesaOS;
        $brutoTotal = $brutoVendas + $brutoOS;
        $despesaTotal = $despesaVendas + $despesaOS;
        $lucroTotal = $brutoTotal - $despesaTotal;
        $pdf = Pdf::loadView('relatorios.pdf.balanco_financeiro', compact('data_inicial', 'data_final', 'brutoVendas', 'despesaVendas', 'lucroVendas', 'brutoOS', 'despesaOS', 'lucroOS', 'brutoTotal', 'despesaTotal', 'lucroTotal'));
        return $pdf->stream('balanco_financeiro.pdf');
    }

    public function produtos(Request $request)
    {
        $query = \App\Models\Produto::with('fornecedor')->where('credencial_id', Auth::user()->credencial_id)->where('quantidade', '>=', 1);
        if ($request->filled('nome')) {
            $query->where('nome', 'like', '%' . $request->nome . '%');
        }
        if ($request->filled('fornecedor_id')) {
            $query->where('fornecedor_id', $request->fornecedor_id);
        }
        $produtos = $query->orderBy('nome')->get();
        $fornecedores = \App\Models\Fornecedor::where('credencial_id', Auth::user()->credencial_id)->orderBy('nome_fantasia')->get();
        return view('relatorios.produtos', compact('produtos', 'fornecedores'));
    }

    public function produtosPdf(Request $request)
    {
        $query = \App\Models\Produto::with('fornecedor')->where('credencial_id', Auth::user()->credencial_id)->where('quantidade', '>=', 1);
        if ($request->filled('nome')) {
            $query->where('nome', 'like', '%' . $request->nome . '%');
        }
        if ($request->filled('fornecedor_id')) {
            $query->where('fornecedor_id', $request->fornecedor_id);
        }
        $produtos = $query->orderBy('nome')->get();
        $fornecedores = \App\Models\Fornecedor::where('credencial_id', Auth::user()->credencial_id)->orderBy('nome_fantasia')->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('relatorios.pdf.produtos', compact('produtos', 'fornecedores'));
        return $pdf->stream('relatorio_produtos.pdf');
    }

    public function produtosAbaixoMinimo(Request $request)
    {
        $query = \App\Models\Produto::with('fornecedor')
            ->where('credencial_id', Auth::user()->credencial_id)
            ->whereColumn('quantidade', '<', 'estoque_minimo');
        if ($request->filled('nome')) {
            $query->where('nome', 'like', '%' . $request->nome . '%');
        }
        if ($request->filled('fornecedor_id')) {
            $query->where('fornecedor_id', $request->fornecedor_id);
        }
        $produtos = $query->orderBy('nome')->get();
        $fornecedores = \App\Models\Fornecedor::where('credencial_id', Auth::user()->credencial_id)->orderBy('nome_fantasia')->get();
        return view('relatorios.produtos_abaixo_minimo', compact('produtos', 'fornecedores'));
    }

    public function produtosAbaixoMinimoPdf(Request $request)
    {
        $query = \App\Models\Produto::with('fornecedor')
            ->where('credencial_id', Auth::user()->credencial_id)
            ->whereColumn('quantidade', '<', 'estoque_minimo');
        if ($request->filled('nome')) {
            $query->where('nome', 'like', '%' . $request->nome . '%');
        }
        if ($request->filled('fornecedor_id')) {
            $query->where('fornecedor_id', $request->fornecedor_id);
        }
        $produtos = $query->orderBy('nome')->get();
        $fornecedores = \App\Models\Fornecedor::where('credencial_id', Auth::user()->credencial_id)->orderBy('nome_fantasia')->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('relatorios.pdf.produtos_abaixo_minimo', compact('produtos', 'fornecedores'));
        return $pdf->stream('produtos_abaixo_minimo.pdf');
    }

    public function produtosMaiorSaida(Request $request)
    {
        $query = \App\Models\Produto::with('fornecedor')
            ->where('credencial_id', Auth::user()->credencial_id)
            ->withSum(['vendaItems as quantidade_vendida' => function($q) {
                $q->whereHas('venda', function($q2) {
                    $q2->where('tipo', 'venda');
                });
            }], 'quantidade');
        if ($request->filled('nome')) {
            $query->where('nome', 'like', '%' . $request->nome . '%');
        }
        if ($request->filled('fornecedor_id')) {
            $query->where('fornecedor_id', $request->fornecedor_id);
        }
        $produtos = $query->orderByDesc('quantidade_vendida')->get()->filter(function($produto) {
            return $produto->quantidade_vendida > 0;
        });
        $fornecedores = \App\Models\Fornecedor::where('credencial_id', Auth::user()->credencial_id)->orderBy('nome_fantasia')->get();
        return view('relatorios.produtos_maior_saida', compact('produtos', 'fornecedores'));
    }

    public function produtosMaiorSaidaPdf(Request $request)
    {
        $query = \App\Models\Produto::with('fornecedor')
            ->where('credencial_id', Auth::user()->credencial_id)
            ->withSum(['vendaItems as quantidade_vendida' => function($q) {
                $q->whereHas('venda', function($q2) {
                    $q2->where('tipo', 'venda');
                });
            }], 'quantidade');
        if ($request->filled('nome')) {
            $query->where('nome', 'like', '%' . $request->nome . '%');
        }
        if ($request->filled('fornecedor_id')) {
            $query->where('fornecedor_id', $request->fornecedor_id);
        }
        $produtos = $query->orderByDesc('quantidade_vendida')->get()->filter(function($produto) {
            return $produto->quantidade_vendida > 0;
        });
        $fornecedores = \App\Models\Fornecedor::where('credencial_id', Auth::user()->credencial_id)->orderBy('nome_fantasia')->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('relatorios.pdf.produtos_maior_saida', compact('produtos', 'fornecedores'));
        return $pdf->stream('produtos_maior_saida.pdf');
    }

    public function produtosParados(Request $request)
    {
        $dias = $request->input('dias', 30);
        $dataLimite = now()->subDays($dias);
        $query = \App\Models\Produto::with('fornecedor')
            ->where('credencial_id', Auth::user()->credencial_id)
            ->whereDoesntHave('vendaItems', function($q) use ($dataLimite) {
                $q->whereHas('venda', function($q2) use ($dataLimite) {
                    $q2->where('tipo', 'venda')->whereDate('created_at', '>=', $dataLimite);
                });
            });
        if ($request->filled('nome')) {
            $query->where('nome', 'like', '%' . $request->nome . '%');
        }
        if ($request->filled('fornecedor_id')) {
            $query->where('fornecedor_id', $request->fornecedor_id);
        }
        $produtos = $query->orderBy('nome')->get();
        $fornecedores = \App\Models\Fornecedor::where('credencial_id', Auth::user()->credencial_id)->orderBy('nome_fantasia')->get();
        return view('relatorios.produtos_parados', compact('produtos', 'fornecedores', 'dias'));
    }

    public function produtosParadosPdf(Request $request)
    {
        $dias = $request->input('dias', 30);
        $dataLimite = now()->subDays($dias);
        $query = \App\Models\Produto::with('fornecedor')
            ->where('credencial_id', Auth::user()->credencial_id)
            ->whereDoesntHave('vendaItems', function($q) use ($dataLimite) {
                $q->whereHas('venda', function($q2) use ($dataLimite) {
                    $q2->where('tipo', 'venda')->whereDate('created_at', '>=', $dataLimite);
                });
            });
        if ($request->filled('nome')) {
            $query->where('nome', 'like', '%' . $request->nome . '%');
        }
        if ($request->filled('fornecedor_id')) {
            $query->where('fornecedor_id', $request->fornecedor_id);
        }
        $produtos = $query->orderBy('nome')->get();
        $fornecedores = \App\Models\Fornecedor::where('credencial_id', Auth::user()->credencial_id)->orderBy('nome_fantasia')->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('relatorios.pdf.produtos_parados', compact('produtos', 'fornecedores', 'dias'));
        return $pdf->stream('produtos_parados.pdf');
    }

    public function clientesFrequentes(Request $request)
    {
        $query = \App\Models\Cliente::where('credencial_id', Auth::user()->credencial_id)
            ->withCount(['vendas as total_compras' => function($q) {
                $q->where('tipo', 'venda');
            }])
            ->withSum(['vendas as volume_compras' => function($q) {
                $q->where('tipo', 'venda');
            }], 'valor_total');
        if ($request->filled('nome')) {
            $query->where('nome', 'like', '%' . $request->nome . '%');
        }
        if ($request->filled('telefone')) {
            $query->where('telefone', 'like', '%' . $request->telefone . '%');
        }
        $clientes = $query->orderByDesc('volume_compras')->get();
        return view('relatorios.clientes_frequentes', compact('clientes'));
    }

    public function clientesFrequentesPdf(Request $request)
    {
        $query = \App\Models\Cliente::where('credencial_id', Auth::user()->credencial_id)
            ->withCount(['vendas as total_compras' => function($q) {
                $q->where('tipo', 'venda');
            }])
            ->withSum(['vendas as volume_compras' => function($q) {
                $q->where('tipo', 'venda');
            }], 'valor_total');
        if ($request->filled('nome')) {
            $query->where('nome', 'like', '%' . $request->nome . '%');
        }
        if ($request->filled('telefone')) {
            $query->where('telefone', 'like', '%' . $request->telefone . '%');
        }
        $clientes = $query->orderByDesc('volume_compras')->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('relatorios.pdf.clientes_frequentes', compact('clientes'));
        return $pdf->stream('clientes_frequentes.pdf');
    }

    /**
     * Relatório de Contas a Receber (Boletos)
     */
    public function contasReceber()
    {
        // Parcelas de vendas
        $parcelasVendas = Parcela::with(['cliente', 'venda.itens.produto'])
            ->whereHas('venda', function($q) {
                $q->where('tipo_pagamento', 'boleto');
            })
            ->whereIn('status', ['pendente', 'atrasado'])
            ->whereNotNull('venda_id')
            ->orderBy('data_vencimento')
            ->get();

        // Parcelas de ordens de serviço
        $parcelasOrdens = Parcela::with(['cliente', 'ordemServico'])
            ->whereHas('ordemServico', function($q) {
                $q->where('tipo_pagamento', 'boleto');
            })
            ->whereIn('status', ['pendente', 'atrasado'])
            ->whereNotNull('ordem_servico_id')
            ->orderBy('data_vencimento')
            ->get();

        // Log para debug
        Log::info('Contas a receber - Debug', [
            'parcelas_vendas_count' => $parcelasVendas->count(),
            'parcelas_ordens_count' => $parcelasOrdens->count(),
            'parcelas_vendas' => $parcelasVendas->map(function($p) {
                return [
                    'id' => $p->id,
                    'venda_id' => $p->venda_id,
                    'cliente' => $p->cliente->nome ?? 'N/A',
                    'valor' => $p->valor_parcela,
                    'status' => $p->status
                ];
            }),
            'parcelas_ordens' => $parcelasOrdens->map(function($p) {
                return [
                    'id' => $p->id,
                    'ordem_servico_id' => $p->ordem_servico_id,
                    'cliente' => $p->cliente->nome ?? 'N/A',
                    'valor' => $p->valor_parcela,
                    'status' => $p->status
                ];
            })
        ]);

        // Combinar as parcelas
        $parcelas = $parcelasVendas->concat($parcelasOrdens);

        // Agrupar por cliente e origem (venda ou ordem de serviço)
        $agrupado = $parcelas->groupBy(function($item) {
            $tipo = $item->venda_id ? 'venda' : 'ordem';
            $id = $item->venda_id ?? $item->ordem_servico_id;
            return $item->cliente_id . '-' . $tipo . '-' . $id;
        });

        $total = $parcelas->sum('valor_parcela');

        return view('relatorios.contas_receber', compact('agrupado', 'total'));
    }

    /**
     * Marcar parcela como paga
     */
    public function pagarParcela($id)
    {
        $parcela = Parcela::findOrFail($id);
        $parcela->status = 'pago';
        $parcela->data_pagamento = now();
        $parcela->save();

        // Se todas as parcelas da venda estiverem pagas, pode fazer lógica extra se quiser
        return Redirect::route('relatorios.contasReceber')->with('success', 'Parcela marcada como paga!');
    }

    /**
     * Relatório de Comissão por Usuário
     */
    public function comissao(Request $request)
    {
        $credencialId = auth()->user()->credencial_id;
        $data_inicial = $request->input('data_inicial');
        $data_final = $request->input('data_final');

        $usuarios = \App\Models\User::where('credencial_id', $credencialId)->get();
        $relatorio = [];

        foreach ($usuarios as $usuario) {
            $vendas = \App\Models\Venda::where('user_id', $usuario->id)
                ->where('credencial_id', $credencialId)
                ->where('status', '!=', 'cancelado') // Excluir vendas canceladas
                ->when($data_inicial, function($q) use ($data_inicial) {
                    $q->whereDate('created_at', '>=', $data_inicial);
                })
                ->when($data_final, function($q) use ($data_final) {
                    $q->whereDate('created_at', '<=', $data_final);
                })
                ->with(['itens.produto'])
                ->get();

            $total_vendas = 0;
            $total_comissao = 0;
            $produtos = [];

            foreach ($vendas as $venda) {
                foreach ($venda->itens as $item) {
                    $subtotal = $item->subtotal;
                    $comissao_percentual = $item->produto->comissao_percentual ?? 0;
                    $comissao = ($subtotal * $comissao_percentual) / 100;
                    $total_vendas += $subtotal;
                    $total_comissao += $comissao;
                    $produtos[] = [
                        'nome' => $item->produto->nome ?? '-',
                        'quantidade' => $item->quantidade,
                        'subtotal' => $subtotal,
                        'comissao_percentual' => $comissao_percentual,
                        'comissao' => $comissao,
                    ];
                }
            }

            $relatorio[] = [
                'usuario' => $usuario,
                'produtos' => $produtos,
                'total_vendas' => $total_vendas,
                'total_comissao' => $total_comissao,
            ];
        }

        return view('relatorios.comissao', [
            'relatorio' => $relatorio,
            'data_inicial' => $data_inicial,
            'data_final' => $data_final,
        ]);
    }

    public function comissaoPdf(Request $request)
    {
        $credencialId = auth()->user()->credencial_id;
        $data_inicial = $request->input('data_inicial');
        $data_final = $request->input('data_final');

        $usuarios = \App\Models\User::where('credencial_id', $credencialId)->get();
        $relatorio = [];

        foreach ($usuarios as $usuario) {
            $vendas = \App\Models\Venda::where('user_id', $usuario->id)
                ->where('credencial_id', $credencialId)
                ->where('status', '!=', 'cancelado') // Excluir vendas canceladas
                ->when($data_inicial, function($q) use ($data_inicial) {
                    $q->whereDate('created_at', '>=', $data_inicial);
                })
                ->when($data_final, function($q) use ($data_final) {
                    $q->whereDate('created_at', '<=', $data_final);
                })
                ->with(['itens.produto'])
                ->get();

            $total_vendas = 0;
            $total_comissao = 0;
            $produtos = [];

            foreach ($vendas as $venda) {
                foreach ($venda->itens as $item) {
                    $subtotal = $item->subtotal;
                    $comissao_percentual = $item->produto->comissao_percentual ?? 0;
                    $comissao = ($subtotal * $comissao_percentual) / 100;
                    $total_vendas += $subtotal;
                    $total_comissao += $comissao;
                    $produtos[] = [
                        'nome' => $item->produto->nome ?? '-',
                        'quantidade' => $item->quantidade,
                        'subtotal' => $subtotal,
                        'comissao_percentual' => $comissao_percentual,
                        'comissao' => $comissao,
                    ];
                }
            }

            $relatorio[] = [
                'usuario' => $usuario,
                'produtos' => $produtos,
                'total_vendas' => $total_vendas,
                'total_comissao' => $total_comissao,
            ];
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('relatorios.pdf.comissao', [
            'relatorio' => $relatorio,
            'data_inicial' => $data_inicial,
            'data_final' => $data_final,
        ]);
        return $pdf->stream('relatorio_comissao.pdf');
    }
} 