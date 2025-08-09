<?php

namespace App\Http\Controllers;

use App\Models\OrdemServico;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use App\Mail\DocumentMail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class OrdemServicoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $credencialId = auth()->user()->credencial_id;
        $ordemServicos = OrdemServico::with('cliente')
            ->where('credencial_id', $credencialId)
            ->latest()
            ->get();
        return view('ordens.index', compact('ordemServicos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clientes = Cliente::where('credencial_id', auth()->user()->credencial_id)->get();
        return view('ordens.create', compact('clientes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'descricao_servico' => 'required|string',
            'orcamento' => 'required|numeric',
            'custos' => 'nullable|numeric',
            'observacoes' => 'nullable|string',
            'gerar_nfe' => 'required|in:0,1',
        ]);

        $ordemServico = OrdemServico::create([
            'credencial_id' => auth()->user()->credencial_id,
            'cliente_id' => $request->cliente_id,
            'descricao_servico' => $request->descricao_servico,
            'orcamento' => $request->orcamento,
            'custos' => $request->custos,
            'observacoes' => $request->observacoes,
            'gerar_nfe' => $request->gerar_nfe,
            'nfe_emitida' => false,
            'validade_orcamento' => Carbon::now()->addDay()->toDateString(),
            'status' => 'pendente',
            'aprovado_reprovado' => 'pendente',
        ]);

        return redirect()->route('ordens.index')->with('success', 'Ordem de Serviço criada com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(OrdemServico $ordemServico)
    {
        if ($ordemServico->credencial_id !== auth()->user()->credencial_id) {
            abort(403, 'Você não tem permissão para visualizar esta ordem de serviço.');
        }
        return view('ordens.show', compact('ordemServico'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(OrdemServico $ordemServico)
    {
        if ($ordemServico->credencial_id !== auth()->user()->credencial_id) {
            abort(403, 'Você não tem permissão para editar esta ordem de serviço.');
        }
        $clientes = Cliente::where('credencial_id', auth()->user()->credencial_id)->get();
        return view('ordens.edit', compact('ordemServico', 'clientes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, OrdemServico $ordemServico)
    {
        if ($ordemServico->credencial_id !== auth()->user()->credencial_id) {
            abort(403, 'Você não tem permissão para atualizar esta ordem de serviço.');
        }
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'descricao_servico' => 'required|string',
            'orcamento' => 'required|numeric',
            'custos' => 'nullable|numeric',
            'status' => 'required|string|in:pendente,concluido,reprovado',
            'aprovado_reprovado' => 'required|string|in:pendente,aprovado,reprovado',
            'ciente_assinatura_cliente' => 'boolean',
            'data_assinatura' => 'nullable|date',
            'hora_assinatura' => 'nullable|date_format:H:i:s',
            'observacoes' => 'nullable|string',
        ]);
        $ordemServico->update($request->all());
        return redirect()->route('ordens.index')->with('success', 'Ordem de Serviço atualizada com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OrdemServico $ordemServico)
    {
        if ($ordemServico->credencial_id !== auth()->user()->credencial_id) {
            abort(403, 'Você não tem permissão para excluir esta ordem de serviço.');
        }
        $ordemServico->delete();
        return redirect()->route('ordens.index')->with('success', 'Ordem de Serviço excluída com sucesso!');
    }

    /**
     * Gera e imprime o orçamento da Ordem de Serviço em PDF.
     */
    public function imprimirOrcamento(OrdemServico $ordemServico)
    {
        $credencial = auth()->user()->credencial;
        return view('documents.orcamento', compact('ordemServico', 'credencial'));
    }

    /**
     * Marca a Ordem de Serviço como aprovada.
     */
    public function aprovar(OrdemServico $ordemServico)
    {
        $ordemServico->update([
            'aprovado_reprovado' => 'aprovado',
            'status' => 'pendente',
        ]);
        return redirect()->back()->with('success', 'Orçamento aprovado e OS pendente de execução.');
    }

    /**
     * Marca a Ordem de Serviço como reprovada.
     */
    public function reprovar(OrdemServico $ordemServico)
    {
        $ordemServico->update([
            'aprovado_reprovado' => 'reprovado',
            'status' => 'reprovado',
        ]);
        return redirect()->back()->with('success', 'Orçamento reprovado.');
    }

    /**
     * Marca a Ordem de Serviço como concluída e gera NFe se necessário.
     */
    public function concluir(OrdemServico $ordemServico)
    {
        try {
            Log::info('=== INÍCIO DA CONCLUSÃO DE O.S. ===', [
                'ordem_id' => $ordemServico->id,
                'gerar_nfe' => $ordemServico->gerar_nfe,
                'nfe_emitida' => $ordemServico->nfe_emitida,
                'status_atual' => $ordemServico->status,
                'cliente_id' => $ordemServico->cliente_id,
                'valor_orcamento' => $ordemServico->orcamento
            ]);

            // Atualiza o status para concluído
            $ordemServico->update([
                'status' => 'concluido',
            ]);

            Log::info('Status da O.S. atualizado para concluído', [
                'ordem_id' => $ordemServico->id,
                'novo_status' => 'concluido'
            ]);

            // Verifica se deve gerar NFe
            if ($ordemServico->gerar_nfe && !$ordemServico->nfe_emitida) {
                Log::info('Iniciando emissão de NFe para O.S.', [
                    'ordem_id' => $ordemServico->id,
                    'gerar_nfe' => $ordemServico->gerar_nfe,
                    'nfe_emitida' => $ordemServico->nfe_emitida
                ]);

                // Gera NFe de serviço
                $nfeController = new NFeController();
                $resultado = $nfeController->emitirNFeServico($ordemServico);
                
                Log::info('Resultado da emissão de NFe:', [
                    'ordem_id' => $ordemServico->id,
                    'resultado' => $resultado
                ]);
                
                if ($resultado['success']) {
                    $ordemServico->update(['nfe_emitida' => true]);
                    
                    Log::info('NFe emitida com sucesso, atualizando O.S.', [
                        'ordem_id' => $ordemServico->id,
                        'nfe_emitida' => true
                    ]);
                    
                    // Verificar se é NFe temporária
                    $isTemporaria = isset($resultado['temporaria']) ? $resultado['temporaria'] : (isset($resultado['data']['temporaria']) ? $resultado['data']['temporaria'] : false);
                    
                    $responseData = [
                        'success' => true,
                        'message' => 'Ordem de Serviço concluída e NFe emitida com sucesso!',
                        'ordem_id' => $ordemServico->id,
                        'nfe_emitida' => true,
                        'nfe_temporaria' => $isTemporaria,
                        'download_pdf_url' => $isTemporaria ? route('nfe.local.pdf', $ordemServico->id) : route('nfe.pdf', $ordemServico->id),
                        'download_xml_url' => $isTemporaria ? route('nfe.local.xml', $ordemServico->id) : route('nfe.xml', $ordemServico->id)
                    ];
                    
                    Log::info('Resposta JSON sendo enviada (com NFe):', $responseData);
                    
                    // Retorna resposta JSON para permitir download automático
                    return response()->json($responseData);
                } else {
                    Log::error('Erro na emissão de NFe para O.S.', [
                        'ordem_id' => $ordemServico->id,
                        'erro' => $resultado['message'] ?? 'Erro desconhecido'
                    ]);

                    return response()->json([
                        'success' => false,
                        'message' => 'Ordem de Serviço concluída, mas houve erro ao emitir NFe: ' . $resultado['message']
                    ]);
                }
            } else {
                $motivo = 'NFe não solicitada';
                if ($ordemServico->gerar_nfe && $ordemServico->nfe_emitida) {
                    $motivo = 'NFe já foi emitida';
                } elseif (!$ordemServico->gerar_nfe) {
                    $motivo = 'NFe não foi solicitada na criação da O.S.';
                }

                Log::info('O.S. concluída sem emissão de NFe', [
                    'ordem_id' => $ordemServico->id,
                    'gerar_nfe' => $ordemServico->gerar_nfe,
                    'nfe_emitida' => $ordemServico->nfe_emitida,
                    'motivo' => $motivo
                ]);

                // Gerar documento de serviço quando não solicitar NFe
                if (!$ordemServico->gerar_nfe) {
                    Log::info('Gerando documento de serviço para O.S. sem NFe', [
                        'ordem_id' => $ordemServico->id,
                        'gerar_nfe' => $ordemServico->gerar_nfe,
                        'nfe_emitida' => $ordemServico->nfe_emitida
                    ]);
                    
                    $documentoResultado = $this->gerarDocumentoServico($ordemServico);
                    
                    Log::info('Resultado da geração do documento de serviço:', [
                        'ordem_id' => $ordemServico->id,
                        'resultado' => $documentoResultado
                    ]);
                    
                    if ($documentoResultado['success']) {
                        $responseData = [
                            'success' => true,
                            'message' => 'Ordem de Serviço concluída e documento de serviço gerado!',
                            'ordem_id' => $ordemServico->id,
                            'nfe_emitida' => false,
                            'documento_gerado' => true,
                            'download_pdf_url' => $documentoResultado['pdf_url'],
                            'tipo_documento' => 'documento_servico'
                        ];
                        
                        Log::info('Documento de serviço gerado com sucesso, resposta preparada:', [
                            'ordem_id' => $ordemServico->id,
                            'response_data' => $responseData
                        ]);
                    } else {
                        $responseData = [
                            'success' => true,
                            'message' => 'Ordem de Serviço concluída.',
                            'ordem_id' => $ordemServico->id,
                            'nfe_emitida' => false,
                            'documento_gerado' => false
                        ];
                        
                        Log::error('Falha ao gerar documento de serviço:', [
                            'ordem_id' => $ordemServico->id,
                            'erro' => $documentoResultado['message'] ?? 'Erro desconhecido'
                        ]);
                    }
                } else {
                    // Mesmo sem NFe, tentar gerar documento de serviço
                    Log::info('Tentando gerar documento de serviço mesmo sem NFe', [
                        'ordem_id' => $ordemServico->id
                    ]);
                    
                    $documentoResultado = $this->gerarDocumentoServico($ordemServico);
                    
                    if ($documentoResultado['success']) {
                        $responseData = [
                            'success' => true,
                            'message' => 'Ordem de Serviço concluída e documento de serviço gerado!',
                            'ordem_id' => $ordemServico->id,
                            'nfe_emitida' => false,
                            'documento_gerado' => true,
                            'download_pdf_url' => $documentoResultado['pdf_url'],
                            'tipo_documento' => 'documento_servico'
                        ];
                    } else {
                        $responseData = [
                            'success' => true,
                            'message' => 'Ordem de Serviço concluída.',
                            'ordem_id' => $ordemServico->id,
                            'nfe_emitida' => false,
                            'documento_gerado' => false
                        ];
                    }
                }
            }

            Log::info('Resposta JSON sendo enviada (sem NFe):', $responseData);

            return response()->json($responseData);
            
        } catch (\Exception $e) {
            Log::error('Erro ao concluir ordem de serviço:', [
                'ordem_id' => $ordemServico->id,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erro ao concluir ordem de serviço: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Força a geração de NFe para uma ordem de serviço já concluída
     */
    public function forcarGerarNFe(OrdemServico $ordemServico)
    {
        try {
            Log::info('=== FORÇANDO GERAÇÃO DE NFE ===', [
                'ordem_id' => $ordemServico->id,
                'gerar_nfe_atual' => $ordemServico->gerar_nfe,
                'nfe_emitida' => $ordemServico->nfe_emitida,
                'status' => $ordemServico->status
            ]);

            // Verifica se a ordem está concluída
            if ($ordemServico->status !== 'concluido') {
                return response()->json([
                    'success' => false,
                    'message' => 'A ordem de serviço deve estar concluída para gerar NFe'
                ], 400);
            }

            // Verifica se já tem NFe emitida
            if ($ordemServico->nfe_emitida) {
                return response()->json([
                    'success' => false,
                    'message' => 'Esta ordem de serviço já possui NFe emitida'
                ], 400);
            }

            // Marca para gerar NFe
            $ordemServico->update(['gerar_nfe' => true]);

            Log::info('Ordem marcada para gerar NFe', [
                'ordem_id' => $ordemServico->id,
                'novo_gerar_nfe' => true
            ]);

            // Gera NFe de serviço
            $nfeController = new NFeController();
            $resultado = $nfeController->emitirNFeServico($ordemServico);
            
            Log::info('Resultado da emissão forçada de NFe:', [
                'ordem_id' => $ordemServico->id,
                'resultado' => $resultado
            ]);
            
            if ($resultado['success']) {
                $ordemServico->update(['nfe_emitida' => true]);
                
                Log::info('NFe emitida com sucesso (forçada)', [
                    'ordem_id' => $ordemServico->id,
                    'nfe_emitida' => true
                ]);
                
                // Verificar se é NFe temporária
                $isTemporaria = isset($resultado['temporaria']) ? $resultado['temporaria'] : (isset($resultado['data']['temporaria']) ? $resultado['data']['temporaria'] : false);
                
                $responseData = [
                    'success' => true,
                    'message' => 'NFe emitida com sucesso!',
                    'ordem_id' => $ordemServico->id,
                    'nfe_emitida' => true,
                    'nfe_temporaria' => $isTemporaria,
                    'download_pdf_url' => $isTemporaria ? route('nfe.local.pdf', $ordemServico->id) : route('nfe.pdf', $ordemServico->id),
                    'download_xml_url' => $isTemporaria ? route('nfe.local.xml', $ordemServico->id) : route('nfe.xml', $ordemServico->id)
                ];
                
                Log::info('Resposta JSON sendo enviada (NFe forçada):', $responseData);
                
                return response()->json($responseData);
            } else {
                Log::error('Erro na emissão forçada de NFe', [
                    'ordem_id' => $ordemServico->id,
                    'erro' => $resultado['message'] ?? 'Erro desconhecido'
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao emitir NFe: ' . $resultado['message']
                ]);
            }
            
        } catch (\Exception $e) {
            Log::error('Erro ao forçar geração de NFe:', [
                'ordem_id' => $ordemServico->id,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erro ao gerar NFe: ' . $e->getMessage()
            ]);
        }
    }

    public function enviarOrcamentoPorEmail(Request $request, OrdemServico $ordemServico)
    {
        $request->validate(['email' => 'required|email']);

        try {
            $credencial = auth()->user()->credencial;
            $pdf = Pdf::loadView('documents.orcamento', compact('ordemServico', 'credencial'));
            $pdfContent = $pdf->output();
            
            $fileName = 'orcamento-os-' . $ordemServico->id . '.pdf';
            $subjectText = 'Orçamento da Ordem de Serviço #' . $ordemServico->id;

            Mail::to($request->email)->send(new DocumentMail($pdfContent, $fileName, $subjectText));

            return redirect()->route('ordens.index')->with('success', 'Orçamento enviado com sucesso para ' . $request->email);
        } catch (\Exception $e) {
            return redirect()->route('ordens.index')->with('error', 'Falha ao enviar o e-mail: ' . $e->getMessage());
        }
    }

    /**
     * Configura o pagamento da ordem de serviço
     */
    public function configurarPagamento(Request $request, OrdemServico $ordemServico)
    {
        if ($ordemServico->credencial_id !== auth()->user()->credencial_id) {
            abort(403, 'Você não tem permissão para configurar pagamento desta ordem de serviço.');
        }

        $request->validate([
            'tipo_pagamento' => 'required|in:dinheiro,pix,cartao_credito,cartao_debito,boleto',
            'parcelas' => 'nullable|integer|min:1|max:12',
            'juros_percentual' => 'nullable|numeric|min:0|max:100',
            'melhor_dia_vencimento' => 'nullable|integer|min:1|max:28',
        ]);

        try {
            // Atualizar a ordem de serviço com os dados de pagamento
            $ordemServico->update([
                'tipo_pagamento' => $request->tipo_pagamento,
                'parcelas' => $request->parcelas,
                'juros_percentual' => $request->juros_percentual,
                'melhor_dia_vencimento' => $request->melhor_dia_vencimento,
            ]);

            // Se for boleto, criar as parcelas
            if ($request->tipo_pagamento === 'boleto' && $request->parcelas >= 1) {
                $parcelas = (int) $request->parcelas;
                $jurosPercentual = (float) ($request->juros_percentual ?? 0);
                $melhorDia = (int) ($request->melhor_dia_vencimento ?? 10);
                
                Log::info('Criando parcelas para ordem de serviço', [
                    'ordem_id' => $ordemServico->id,
                    'parcelas' => $parcelas,
                    'juros_percentual' => $jurosPercentual,
                    'melhor_dia' => $melhorDia,
                    'valor_original' => $ordemServico->orcamento
                ]);
                
                // Calcular valor com juros
                $valorComJuros = $ordemServico->orcamento * (1 + ($jurosPercentual / 100));
                $valorParcela = round($valorComJuros / $parcelas, 2);
                
                Log::info('Valores calculados', [
                    'valor_com_juros' => $valorComJuros,
                    'valor_parcela' => $valorParcela
                ]);
                
                $dataBase = now();
                for ($i = 1; $i <= $parcelas; $i++) {
                    // Começa a contar a partir do mês seguinte
                    $dataVencimento = $dataBase->copy()->addMonths($i);
                    
                    // Definir o dia do vencimento
                    try {
                        $dataVencimento->setDay($melhorDia);
                    } catch (\Exception $e) {
                        // Se o dia não existe no mês, usar o último dia do mês
                        $dataVencimento = $dataVencimento->endOfMonth();
                    }
                    
                    $parcela = $ordemServico->parcelas()->create([
                        'cliente_id' => $ordemServico->cliente_id,
                        'numero_parcela' => $i,
                        'valor_parcela' => $valorParcela,
                        'data_vencimento' => $dataVencimento->toDateString(),
                        'status' => 'pendente',
                    ]);
                    
                    Log::info('Parcela criada', [
                        'parcela_id' => $parcela->id,
                        'numero_parcela' => $i,
                        'valor_parcela' => $valorParcela,
                        'data_vencimento' => $dataVencimento->toDateString(),
                        'ordem_servico_id' => $parcela->ordem_servico_id
                    ]);
                }
                
                Log::info('Todas as parcelas foram criadas com sucesso', [
                    'ordem_id' => $ordemServico->id,
                    'total_parcelas' => $parcelas
                ]);
            }

            return redirect()->back()->with('success', 'Pagamento configurado com sucesso!');
            
        } catch (\Exception $e) {
            Log::error('Erro ao configurar pagamento da O.S.', [
                'ordem_id' => $ordemServico->id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()->with('error', 'Erro ao configurar pagamento: ' . $e->getMessage());
        }
    }

    /**
     * Gera documento de serviço para O.S. sem NFe
     */
    private function gerarDocumentoServico(OrdemServico $ordemServico)
    {
        try {
            Log::info('=== INÍCIO DA GERAÇÃO DE DOCUMENTO DE SERVIÇO ===', [
                'ordem_id' => $ordemServico->id,
                'cliente' => $ordemServico->cliente->nome,
                'valor' => $ordemServico->orcamento
            ]);

            // Buscar dados da empresa
            $credencial = auth()->user()->credencial;
            
            Log::info('Dados da credencial carregados:', [
                'credencial_id' => $credencial->id ?? 'N/A',
                'razao_social' => $credencial->razao_social ?? 'N/A'
            ]);
            
            // Verificar se o diretório existe
            $documentosDir = storage_path('app/public/documentos/');
            if (!is_dir($documentosDir)) {
                Log::info('Criando diretório de documentos:', ['path' => $documentosDir]);
                if (!mkdir($documentosDir, 0755, true)) {
                    throw new \Exception('Não foi possível criar o diretório de documentos: ' . $documentosDir);
                }
            }
            
            // Verificar permissões do diretório
            if (!is_writable($documentosDir)) {
                throw new \Exception('Diretório de documentos não tem permissão de escrita: ' . $documentosDir);
            }
            
            // Gerar PDF do documento de serviço
            Log::info('Carregando view do documento de serviço...');
            $pdf = \PDF::loadView('documents.documento_servico', [
                'ordemServico' => $ordemServico,
                'credencial' => $credencial
            ]);

            // Nome do arquivo
            $filename = 'documento_servico_' . $ordemServico->id . '.pdf';
            
            // Salvar PDF
            $pdfPath = storage_path('app/public/documentos/' . $filename);
            
            Log::info('Salvando PDF:', [
                'filename' => $filename,
                'path' => $pdfPath
            ]);
            
            $pdf->save($pdfPath);

            Log::info('Documento de serviço gerado com sucesso', [
                'ordem_id' => $ordemServico->id,
                'arquivo' => $filename,
                'caminho' => $pdfPath
            ]);

            return [
                'success' => true,
                'message' => 'Documento de serviço gerado com sucesso!',
                'pdf_url' => route('documentos.servico.pdf', $ordemServico->id),
                'filename' => $filename
            ];

        } catch (\Exception $e) {
            Log::error('Erro ao gerar documento de serviço:', [
                'ordem_id' => $ordemServico->id,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return [
                'success' => false,
                'message' => 'Erro ao gerar documento de serviço: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Baixa o documento de serviço em PDF
     */
    public function baixarDocumentoServico($ordemId)
    {
        try {
            $ordemServico = OrdemServico::findOrFail($ordemId);
            
            // Verificar permissão
            if ($ordemServico->credencial_id !== auth()->user()->credencial_id) {
                abort(403, 'Você não tem permissão para acessar este documento.');
            }

            $filename = 'documento_servico_' . $ordemId . '.pdf';
            $filePath = storage_path('app/public/documentos/' . $filename);

            if (!file_exists($filePath)) {
                // Gerar o documento se não existir
                $resultado = $this->gerarDocumentoServico($ordemServico);
                if (!$resultado['success']) {
                    abort(404, 'Erro ao gerar documento de serviço.');
                }
            }

            return response()->download($filePath, $filename, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $filename . '"'
            ]);

        } catch (\Exception $e) {
            Log::error('Erro ao baixar documento de serviço:', [
                'ordem_id' => $ordemId,
                'error' => $e->getMessage()
            ]);
            
            abort(404, 'Documento não encontrado.');
        }
    }
} 