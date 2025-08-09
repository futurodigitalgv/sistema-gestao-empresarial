<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use App\Models\Cliente;
use App\Models\Venda;
use App\Models\VendaItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Models\Parcela;

class VendaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('vendas.index');
    }

    public function lista()
    {
        $vendas = Venda::with(['cliente', 'itens.produto'])
            ->where('credencial_id', Auth::user()->credencial_id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        return view('vendas.lista', compact('vendas'));
    }

    public function downloadDanfe($vendaId)
    {
        try {
            $microservicoUrl = env('MICROSERVICO_NFE_URL', 'http://31.97.245.161');
            $danfeUrl = $microservicoUrl . '/api/nfe/danfe/' . $vendaId;
            
            Log::info('=== INÍCIO DO DOWNLOAD DE PDF DA VENDA ===', [
                'venda_id' => $vendaId,
                'nfe_emitida' => Venda::find($vendaId)->nfe_emitida ?? false,
                'timestamp' => now()->toISOString()
            ]);
            
            Log::info('Configuração do download do PDF:', [
                'microservico_url' => $microservicoUrl,
                'url_completa' => $danfeUrl,
                'venda_id' => $vendaId
            ]);
            
            Log::info('Iniciando requisição HTTP para PDF...');
            
            $response = Http::timeout(30)->get($danfeUrl);
            
            Log::info('Resposta da VPS para PDF:', [
                'status_code' => $response->status(),
                'successful' => $response->successful(),
                'body_size' => strlen($response->body()),
                'headers' => $response->headers()
            ]);
            
            if ($response->successful()) {
                Log::info('PDF baixado com sucesso da VPS', [
                    'venda_id' => $vendaId,
                    'content_type' => $response->header('Content-Type'),
                    'body_size' => strlen($response->body())
                ]);
                
                return response($response->body(), 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'attachment; filename="DANFE_' . $vendaId . '.pdf"'
                ]);
            } else {
                Log::error('Erro ao baixar PDF da VPS', [
                    'venda_id' => $vendaId,
                    'status_code' => $response->status(),
                    'body' => $response->body()
                ]);
                
                return response()->json(['error' => 'Erro ao baixar DANFE'], 500);
            }
        } catch (\Exception $e) {
            Log::error('Exceção ao baixar DANFE', [
                'venda_id' => $vendaId,
                'error' => $e->getMessage()
            ]);
            
            return response()->json(['error' => 'Erro interno do servidor'], 500);
        }
    }





    public function searchClients(Request $request)
    {
        Log::info('searchClients chamado', ['query' => $request->input('query'), 'user' => Auth::id()]);
        
        try {
            $query = $request->input('query');
            $clientes = Cliente::where('credencial_id', Auth::user()->credencial_id)
                                ->where(function($q) use ($query) {
                                    $q->where('nome', 'like', '%' . $query . '%')
                                      ->orWhere('cpf_cnpj', 'like', '%' . $query . '%');
                                })
                                ->select('id', 'nome', 'cpf_cnpj', 'email', 'telefone')
                                ->limit(10)
                                ->get();

            Log::info('Clientes encontrados', ['count' => $clientes->count()]);
            return response()->json($clientes);
        } catch (\Exception $e) {
            Log::error('Erro em searchClients', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return response()->json(['error' => 'Erro interno'], 500);
        }
    }

    public function store(Request $request)
    {

        $request->validate([
            'tipo' => 'required|in:venda,orcamento',
            'cliente_id' => 'nullable|exists:clientes,id',
            'desconto_valor' => 'nullable|numeric|min:0',
            'desconto_percentual' => 'nullable|numeric|min:0|max:100',
            'tipo_pagamento' => 'nullable|string|max:255',
            'parcelas' => 'nullable|integer|min:1|max:12',
            'juros_percentual' => 'nullable|numeric|min:0',
            'valor_total' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.produto_id' => 'required|exists:produtos,id',
            'items.*.quantidade' => 'required|integer|min:1',
            'items.*.preco_unitario' => 'required|numeric|min:0',
            'items.*.subtotal' => 'required|numeric|min:0',
            'melhor_dia_vencimento' => 'nullable|integer|min:1|max:28',
        ]);

        $tipoOperacao = $request->input('tipo');

        $numeroOrcamento = null;
        $numeroVenda = null;

        // Lógica para gerar o número sequencial (por credencial)
        $credencialId = Auth::user()->credencial_id;
        if ($tipoOperacao === 'orcamento') {
            $ultimoOrcamento = Venda::where('credencial_id', $credencialId)
                                    ->where('tipo', 'orcamento')
                                    ->max('numero_orcamento');
            $numeroOrcamento = ($ultimoOrcamento ?? 0) + 1;
        } else if ($tipoOperacao === 'venda') {
            $ultimaVenda = Venda::where('credencial_id', $credencialId)
                                ->where('tipo', 'venda')
                                ->max('numero_venda');
            $numeroVenda = ($ultimaVenda ?? 0) + 1;
        }

        // Criar a Venda/Orçamento
        DB::beginTransaction();
        try {
            $venda = Venda::create([
                'credencial_id' => Auth::user()->credencial_id,
                'user_id' => Auth::id(),
                'cliente_id' => $request->input('cliente_id'),
                'tipo' => $tipoOperacao,
                'status' => ($tipoOperacao === 'orcamento') ? 'valido' : 'pendente',
                'desconto_valor' => $request->input('desconto_valor', 0),
                'desconto_percentual' => $request->input('desconto_percentual', 0),
                'valor_total' => $request->input('valor_total'),
                'juros_percentual' => $request->input('juros_percentual'),
                'tipo_pagamento' => $request->input('tipo_pagamento'),
                'parcelas' => $request->input('parcelas'),
                'data_validade_orcamento' => ($tipoOperacao === 'orcamento') ? Carbon::now()->addDay() : null,
                'numero_orcamento' => $numeroOrcamento,
                'numero_venda' => $numeroVenda,
            ]);

            // Adicionar itens da venda/orçamento (SEM MODIFICAR ESTOQUE AINDA)
            foreach ($request->input('items') as $itemData) {
                $venda->itens()->create($itemData);
            }

            // Criar parcelas se for pagamento em boleto
            if ($tipoOperacao === 'venda' && $request->input('tipo_pagamento') === 'boleto' && $request->input('parcelas', 1) > 0) {
                $parcelas = $request->input('parcelas');
                $valorParcela = round($venda->valor_total / $parcelas, 2);
                $melhorDia = $request->input('melhor_dia_vencimento', 10);
                $dataBase = now();
                for ($i = 1; $i <= $parcelas; $i++) {
                    // Agora começa a contar a partir do mês seguinte
                    $dataVencimento = $dataBase->copy()->addMonths($i)->setDay($melhorDia);
                    // Se o mês não tem esse dia, pega o último dia do mês
                    if ($dataVencimento->day != $melhorDia) {
                        $dataVencimento = $dataVencimento->endOfMonth();
                    }
                    $venda->parcelas()->create([
                        'cliente_id' => $venda->cliente_id,
                        'numero_parcela' => $i,
                        'valor_parcela' => $valorParcela,
                        'data_vencimento' => $dataVencimento->toDateString(),
                        'status' => 'pendente',
                    ]);
                }
            }

            // Inicializar variável $nfeResponse
            $nfeResponse = null;
            
            if ($request->input('emitir_nfe')) {
                Log::info('=== INÍCIO DO PROCESSAMENTO DE NFE ===', [
                    'venda_id' => $venda->id,
                    'emitir_nfe' => $request->input('emitir_nfe'),
                    'tipo_operacao' => $tipoOperacao
                ]);
                
                try {
                    $nfeResponse = app(\App\Http\Controllers\NFeController::class)->emitirDireto($venda);
                    
                    // Log do resultado da NFe
                    Log::info('Resultado da emissão de NFe:', [
                        'venda_id' => $venda->id,
                        'sucessoNfe' => $nfeResponse['sucessoNfe'] ?? false,
                        'mensagem' => $nfeResponse['mensagem'] ?? 'Sem mensagem',
                        'pdf_url' => $nfeResponse['pdf_url'] ?? null,
                        'nfeResponse_completo' => $nfeResponse
                    ]);
                    
                    if (!($nfeResponse['sucessoNfe'] ?? false)) {
                        // CANCELAR A VENDA AUTOMATICAMENTE EM CASO DE ERRO NA NFE
                        Log::warning('NFe não autorizada - CANCELANDO VENDA AUTOMATICAMENTE', [
                            'venda_id' => $venda->id,
                            'erro_nfe' => $nfeResponse['mensagem'] ?? 'Erro desconhecido'
                        ]);
                        
                        // Remove a venda e todos os itens relacionados
                        $venda->items()->delete(); // Remove itens primeiro
                        $venda->delete(); // Remove a venda
                        DB::rollBack();
                        
                        return response()->json([
                            'success' => false, 
                            'message' => 'Venda cancelada automaticamente devido a erro na NFe: ' . ($nfeResponse['mensagem'] ?? 'Erro ao emitir NFe.')
                        ]);
                    } else {
                        // NFe emitida com sucesso - AGORA SIM MODIFICAR O ESTOQUE
                        Log::info('NFe emitida com sucesso - MODIFICANDO ESTOQUE', [
                            'venda_id' => $venda->id
                        ]);
                        
                        foreach ($venda->itens as $item) {
                            $produto = Produto::find($item->produto_id);
                            if ($produto) {
                                $produto->decrement('quantidade', $item->quantidade);
                                Log::info('Estoque modificado para produto', [
                                    'produto_id' => $produto->id,
                                    'produto_nome' => $produto->nome,
                                    'quantidade_subtraida' => $item->quantidade,
                                    'estoque_atual' => $produto->quantidade
                                ]);
                            }
                        }
                    }
                } catch (\Exception $e) {
                    // CANCELAR A VENDA AUTOMATICAMENTE EM CASO DE EXCEÇÃO NA NFE
                    Log::error('Exceção na emissão de NFe - CANCELANDO VENDA AUTOMATICAMENTE', [
                        'venda_id' => $venda->id,
                        'erro' => $e->getMessage(),
                        'file' => $e->getFile(),
                        'line' => $e->getLine()
                    ]);
                    
                    // Remove a venda e todos os itens relacionados
                    $venda->items()->delete(); // Remove itens primeiro
                    $venda->delete(); // Remove a venda
                    DB::rollBack();
                    
                    return response()->json([
                        'success' => false, 
                        'message' => 'Venda cancelada automaticamente devido a erro na NFe: ' . $e->getMessage()
                    ]);
                }
            } else {
                Log::info('=== VENDA SEM NFE - PROCESSANDO ===', [
                    'venda_id' => $venda->id,
                    'emitir_nfe' => $request->input('emitir_nfe'),
                    'tipo_operacao' => $tipoOperacao
                ]);
                
                // Venda SEM NFe - MODIFICAR ESTOQUE DIRETAMENTE
                if ($tipoOperacao === 'venda') {
                    Log::info('Venda sem NFe - MODIFICANDO ESTOQUE DIRETAMENTE', [
                        'venda_id' => $venda->id
                    ]);
                    
                    foreach ($venda->itens as $item) {
                        $produto = Produto::find($item->produto_id);
                        if ($produto) {
                            $produto->decrement('quantidade', $item->quantidade);
                            Log::info('Estoque modificado para produto (venda sem NFe)', [
                                'produto_id' => $produto->id,
                                'produto_nome' => $produto->nome,
                                'quantidade_subtraida' => $item->quantidade,
                                'estoque_atual' => $produto->quantidade
                            ]);
                        }
                    }
                }
            }
            DB::commit();
            $message = ($tipoOperacao === 'venda') ? 'Venda realizada com sucesso!' : 'Orçamento gerado com sucesso!';
            $pdfUrl = null;
            if ($tipoOperacao === 'orcamento') {
                // Implementar lógica de geração de PDF aqui
                // Ex: $pdfUrl = route('vendas.orcamento-pdf', $venda->id);
            }
            return response()->json([
                'success' => true,
                'message' => $message,
                'venda_id' => $venda->id,
                'tipo_operacao' => $tipoOperacao,
                'emitir_nfe_solicitado' => $request->input('emitir_nfe'),
                'nfe_emitida_sucesso' => ($nfeResponse['sucessoNfe'] ?? false),
                'nfe_pdf_url' => ($nfeResponse['pdf_url'] ?? null),
                'microservico_nfe_base_url' => env('MICROSERVICO_NFE_URL'),
                'debug_nfe_response' => $nfeResponse
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Erro ao salvar venda: ' . $e->getMessage()]);
        }
    }

    /**
     * Gera o PDF de um orçamento.
     *
     * @param  \App\Models\Venda  $venda
     * @return \Illuminate\Http\Response
     */
    public function gerarOrcamentoPdf(Venda $venda)
    {

        if ($venda->tipo !== 'orcamento') {
            abort(400, 'Esta venda não é um orçamento.');
        }

        // Carrega os itens do orçamento, o cliente e a credencial do usuário logado
        $venda->load('items.produto', 'cliente');
        $credencial = auth()->user()->credencial;

        $data = [
            'empresa_nome_fantasia' => $credencial->nome_fantasia ?? $credencial->razao_social,
            'empresa_endereco' => sprintf('%s, %s%s - %s, %s - %s - CEP %s', 
                $credencial->logradouro, 
                $credencial->numero, 
                $credencial->complemento ? ' - ' . $credencial->complemento : '', 
                $credencial->bairro, 
                $credencial->municipio, 
                $credencial->uf, 
                $credencial->cep
            ),
            'empresa_telefone' => $credencial->telefone,
            'venda' => $venda,
            'data_atual' => Carbon::now()->format('d/m/Y H:i:s'),
            'validade_orcamento' => $venda->data_validade_orcamento ? Carbon::parse($venda->data_validade_orcamento)->format('d/m/Y') : Carbon::now()->addDay()->format('d/m/Y'),
            'credencial' => $credencial,
            'ordemServico' => null,
        ];

        $pdf = PDF::loadView('documents.orcamento', $data);
        return $pdf->download('orcamento_' . $venda->id . '.pdf');
    }

    /**
     * Gera o PDF de um comprovante de venda.
     *
     * @param  \App\Models\Venda  $venda
     * @return \Illuminate\Http\Response
     */
    public function gerarComprovantePdf(Venda $venda)
    {

        if ($venda->tipo !== 'venda') {
            abort(400, 'Esta não é uma venda.');
        }

        // Carrega os itens da venda, o cliente e a credencial do usuário logado
        $venda->load('items.produto', 'cliente');
        $credencial = Auth::user()->credencial; // Acessa a credencial do usuário logado

        $data = [
            'empresa_nome_fantasia' => $credencial->nome_fantasia ?? $credencial->razao_social,
            'empresa_endereco' => sprintf('%s, %s%s - %s, %s - %s - CEP %s', 
                $credencial->logradouro, 
                $credencial->numero, 
                $credencial->complemento ? ' - ' . $credencial->complemento : '', 
                $credencial->bairro, 
                $credencial->municipio, 
                $credencial->uf, 
                $credencial->cep
            ),
            'empresa_telefone' => $credencial->telefone,
            'venda' => $venda,
            'data_atual' => Carbon::now()->format('d/m/Y H:i:s'),
        ];

        $pdf = PDF::loadView('documents.comprovante', $data);
        return $pdf->download('comprovante_' . $venda->id . '.pdf');
    }

    /**
     * Envia o PDF de um orçamento/comprovante por e-mail.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Venda  $venda
     * @return \Illuminate\Http\JsonResponse
     */
    public function enviarPdfPorEmail(Request $request, Venda $venda)
    {

        $request->validate([
            'email_para' => 'required|email',
        ]);

        $emailPara = $request->input('email_para');

        try {
            $pdfContent = null;
            $fileName = '';
            $subject = '';

            if ($venda->tipo === 'orcamento') {
                $venda->load('items.produto', 'cliente');
                $credencial = auth()->user()->credencial;
                $data = [
                    'empresa_nome_fantasia' => $credencial->nome_fantasia ?? $credencial->razao_social,
                    'empresa_endereco' => sprintf('%s, %s%s - %s, %s - %s - CEP %s', 
                        $credencial->logradouro, 
                        $credencial->numero, 
                        $credencial->complemento ? ' - ' . $credencial->complemento : '', 
                        $credencial->bairro, 
                        $credencial->municipio, 
                        $credencial->uf, 
                        $credencial->cep
                    ),
                    'empresa_telefone' => $credencial->telefone,
                    'venda' => $venda,
                    'data_atual' => Carbon::now()->format('d/m/Y H:i:s'),
                    'validade_orcamento' => $venda->data_validade_orcamento ? Carbon::parse($venda->data_validade_orcamento)->format('d/m/Y') : Carbon::now()->addDay()->format('d/m/Y'),
                    'credencial' => $credencial,
                    'ordemServico' => null,
                ];
                $pdfContent = PDF::loadView('documents.orcamento', $data)->output();
                $fileName = 'orcamento_' . ($venda->numero_orcamento ?? $venda->id) . '.pdf';
                $subject = 'Seu Orçamento da Futuro Digital Sistemas - Nº ' . ($venda->numero_orcamento ?? $venda->id);
            } else if ($venda->tipo === 'venda') {
                $venda->load('items.produto', 'cliente');
                $credencial = Auth::user()->credencial;
                $data = [
                    'empresa_nome_fantasia' => $credencial->nome_fantasia ?? $credencial->razao_social,
                    'empresa_endereco' => sprintf('%s, %s%s - %s, %s - %s - CEP %s', 
                        $credencial->logradouro, 
                        $credencial->numero, 
                        $credencial->complemento ? ' - ' . $credencial->complemento : '', 
                        $credencial->bairro, 
                        $credencial->municipio, 
                        $credencial->uf, 
                        $credencial->cep
                    ),
                    'empresa_telefone' => $credencial->telefone,
                    'venda' => $venda,
                    'data_atual' => Carbon::now()->format('d/m/Y H:i:s'),
                ];
                $pdfContent = PDF::loadView('documents.comprovante', $data)->output();
                $fileName = 'comprovante_' . ($venda->numero_venda ?? $venda->id) . '.pdf';
                $subject = 'Seu Comprovante de Compra da Futuro Digital Sistemas - Nº ' . ($venda->numero_venda ?? $venda->id);
            } else {
                return response()->json(['success' => false, 'message' => 'Tipo de documento inválido.'], 400);
            }

            // Enviar o e-mail
            Mail::to($emailPara)->send(new \App\Mail\DocumentMail($pdfContent, $fileName, $subject));

            return response()->json(['success' => true, 'message' => 'Documento enviado com sucesso por e-mail!']);
        } catch (\Exception $e) {
            Log::error('Erro ao enviar PDF por e-mail para ' . $emailPara . ': ' . $e->getMessage());
            
            $userMessage = 'Erro ao enviar documento por e-mail. Por favor, tente novamente.';
            // Em modo debug, mostra o erro real para facilitar o diagnóstico.
            if (config('app.debug')) {
                $userMessage = 'Erro de servidor: ' . substr($e->getMessage(), 0, 150) . '...';
            }

            return response()->json(['success' => false, 'message' => $userMessage], 500);
        }
    }

    /**
     * Retorna dados básicos da venda para verificar se tem NFe emitida.
     *
     * @param  \App\Models\Venda  $venda
     * @return \Illuminate\Http\JsonResponse
     */
    public function getDadosVenda(Venda $venda)
    {
        return response()->json([
            'id' => $venda->id,
            'tipo' => $venda->tipo,
            'numero_venda' => $venda->numero_venda,
            'nfe_chave' => $venda->nfe_chave,
            'nfe_protocolo' => $venda->nfe_protocolo,
            'tem_nfe' => !empty($venda->nfe_chave)
        ]);
    }

    /**
     * Cancela uma venda e reverte o estoque dos produtos
     *
     * @param  \App\Models\Venda  $venda
     * @return \Illuminate\Http\JsonResponse
     */
    public function cancelar(Venda $venda)
    {
        try {
            DB::beginTransaction();

            // Verificar se a venda já está cancelada
            if ($venda->status === 'cancelado') {
                return response()->json([
                    'success' => false,
                    'message' => 'Esta venda já está cancelada.'
                ], 400);
            }

            // Verificar se a venda tem NFe emitida
            if ($venda->nfe_emitida && !empty($venda->nfe_chave)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Não é possível cancelar uma venda com NFe emitida. Entre em contato com o suporte.'
                ], 400);
            }

            Log::info('Iniciando cancelamento de venda', [
                'venda_id' => $venda->id,
                'user_id' => Auth::id(),
                'valor_total' => $venda->valor_total
            ]);

            // Reverter quantidade dos produtos
            foreach ($venda->itens as $item) {
                if ($item->produto) {
                    $quantidadeAnterior = $item->produto->quantidade;
                    $item->produto->increment('quantidade', $item->quantidade);
                    
                    Log::info('Quantidade revertida', [
                        'produto_id' => $item->produto->id,
                        'produto_nome' => $item->produto->nome,
                        'quantidade_revertida' => $item->quantidade,
                        'quantidade_anterior' => $quantidadeAnterior,
                        'quantidade_atual' => $item->produto->fresh()->quantidade
                    ]);
                }
            }

            // Cancelar parcelas pendentes (se houver)
            $parcelasCanceladas = Parcela::where('venda_id', $venda->id)
                ->whereIn('status', ['pendente', 'atrasado'])
                ->update(['status' => 'cancelado']);

            Log::info('Parcelas canceladas', [
                'venda_id' => $venda->id,
                'parcelas_canceladas' => $parcelasCanceladas
            ]);

            // Marcar venda como cancelada
            $venda->update([
                'status' => 'cancelado'
            ]);

            DB::commit();

            Log::info('Venda cancelada com sucesso', [
                'venda_id' => $venda->id,
                'user_id' => Auth::id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Venda cancelada com sucesso! A quantidade dos produtos foi revertida.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Erro ao cancelar venda', [
                'venda_id' => $venda->id,
                'user_id' => Auth::id(),
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erro ao cancelar venda: ' . $e->getMessage()
            ], 500);
        }
    }
} 