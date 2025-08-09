<?php

namespace App\Http\Controllers;

use App\Models\Venda;
use App\Models\Credencial;
use App\Models\Cliente;
use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NFeController extends Controller
{
    public function consultar(Request $request)
    {
        $venda = Venda::findOrFail($request->venda_id);
        
        try {
            // URL do microserviço
            $microservicoUrl = env('MICROSERVICO_NFE_URL', 'https://31.97.245.161');
            // Faz a consulta no microserviço
            $response = Http::get($microservicoUrl . '/api/nfe/consultar', [
                'venda_id' => $venda->id
            ]);
            
            if ($response->successful()) {
                $data = $response->json();
                
                if ($data['success']) {
                    return response()->json([
                        'success' => true,
                        'message' => 'NFe consultada com sucesso!',
                        'data' => $data['data']
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => $data['message'] ?? 'Erro ao consultar NFe'
                    ], 400);
                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro de comunicação com o microserviço'
                ], 500);
            }
            
        } catch (\Exception $e) {
            Log::error('Erro ao consultar NFe: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor'
            ], 500);
        }
    }

    public function importar(Request $request)
    {
        $request->validate([
            'venda_id' => 'required|exists:vendas,id',
            'xml_file' => 'required|file|mimes:xml'
        ]);

        try {
            $venda = Venda::findOrFail($request->venda_id);
            
            // Salva o XML
            $xmlPath = $request->file('xml_file')->storeAs(
                'nfe',
                'nfe_' . $venda->id . '.xml',
                'local'
            );
            
            Log::info('XML da NFe importado com sucesso', [
                'venda_id' => $venda->id,
                'xml_path' => $xmlPath
            ]);

            return response()->json([
                'success' => true,
                'message' => 'XML da NFe importado com sucesso!'
            ]);

        } catch (\Exception $e) {
            Log::error('Erro ao importar XML da NFe: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao importar XML da NFe'
            ], 500);
        }
    }

    public function emitir(Request $request)
    {
        $request->validate([
            'venda_id' => 'required|exists:vendas,id'
        ]);

        try {
            $venda = Venda::with(['cliente', 'itens.produto'])
                ->where('credencial_id', auth()->user()->credencial_id)
                ->findOrFail($request->venda_id);
            
            // Verifica se a venda já tem NFe
            if ($venda->nfe_emitida) {
                return response()->json([
                    'success' => false,
                    'message' => 'Esta venda já possui NFe emitida'
                ], 400);
            }
            
            // URL do microserviço
            $microservicoUrl = env('MICROSERVICO_NFE_URL', 'https://31.97.245.161');
            
            // Buscar dados da credencial
            $credencial = auth()->user()->credencial;
            
            // Dados para envio
            $dados = [
                'venda_id' => $venda->id,
                'id' => $venda->id,
                'numero_venda' => $venda->numero_venda,
                'cnpj' => preg_replace('/\D/', '', $credencial->cnpj), // Remove formatação
                'razao_social' => $credencial->razao_social,
                'nome_fantasia' => $credencial->nome_fantasia,
                'inscricao_estadual' => $credencial->inscricao_estadual,
                'inscricao_municipal' => $credencial->inscricao_municipal,
                'cnae' => $credencial->cnae,
                'telefone' => $credencial->telefone,
                'endereco' => [
                'logradouro' => $credencial->logradouro,
                'numero' => $credencial->numero,
                'complemento' => $credencial->complemento,
                'bairro' => $credencial->bairro,
                'municipio' => $credencial->municipio,
                'uf' => $credencial->uf,
                'cep' => $credencial->cep,
                'pais' => $credencial->pais,
                    'codigo_ibge' => $credencial->codigo_ibge
                ],
                'cliente' => [
                    'nome' => $venda->cliente->nome,
                    'cpf_cnpj' => preg_replace('/\D/', '', $venda->cliente->cpf_cnpj), // Remove formatação
                    'ie' => $venda->cliente->ie ?? null, // Adicionar IE do cliente
                    'endereco' => $venda->cliente->endereco,
                    'numero' => $venda->cliente->numero,
                    'complemento' => $venda->cliente->complemento,
                    'bairro' => $venda->cliente->bairro,
                    'municipio' => $venda->cliente->cidade, // Corrigido: cidade -> municipio
                    'estado' => $venda->cliente->estado,
                    'cep' => $venda->cliente->cep,
                    'telefone' => $venda->cliente->telefone,
                    'email' => $venda->cliente->email
                ],
                'itens' => $venda->itens->map(function($item) {
                    return [
                        'produto_id' => $item->produto_id,
                        'nome' => $item->produto->nome,
                        'quantidade' => $item->quantidade,
                        'preco_unitario' => number_format($item->preco_unitario, 2, '.', ''),
                        'subtotal' => number_format($item->subtotal, 2, '.', ''),
                        'ncm' => $item->produto->ncm,
                        'cfop' => $item->produto->cfop,
                        'unidade' => $item->produto->unidade
                    ];
                })->toArray(),
                'valor_total' => number_format($venda->valor_total, 2, '.', ''),
                'desconto_valor' => number_format($venda->desconto_valor ?? 0, 2, '.', ''),
                'tipo_pagamento' => $venda->tipo_pagamento
            ];

            // Log para debug da IE do cliente
            Log::info('IE do cliente sendo enviada para microserviço', [
                'cliente_id' => $venda->cliente->id,
                'cliente_nome' => $venda->cliente->nome,
                'cliente_ie' => $venda->cliente->ie,
                'ie_enviada' => $dados['cliente']['ie']
            ]);
            
            // Log para debug
            Log::info('Dados enviados para o microserviço:', [
                'venda_id' => $venda->id,
                'cnpj' => $dados['cnpj'],
                'razao_social' => $dados['razao_social'],
                'cliente_cpf_cnpj' => $dados['cliente']['cpf_cnpj']
            ]);
            
            // Log da URL completa
            $urlCompleta = $microservicoUrl . '/api/emitir-nfe';
            Log::info('URL completa do microserviço:', [
                'url' => $urlCompleta,
                'microservico_url_env' => env('MICROSERVICO_NFE_URL'),
                'microservico_url_default' => 'http://localhost:8001'
            ]);
            
            // Faz a requisição para o microserviço
            $response = Http::timeout(30)->post($urlCompleta, $dados);
            
            // Log detalhado da resposta
            Log::info('Resposta do microserviço:', [
                'status_code' => $response->status(),
                'successful' => $response->successful(),
                'body' => $response->body(),
                'headers' => $response->headers(),
                'url' => $urlCompleta
            ]);
            
            if ($response->successful()) {
                $data = $response->json();
                
                if ($data['success']) {
                    // Marca a venda como tendo NFe emitida e salva os dados
                    $venda->update([
                        'nfe_emitida' => true,
                        'nfe_chave' => $data['chave'] ?? null,
                        'nfe_protocolo' => $data['protocolo'] ?? null,
                        'nfe_ambiente' => 1 // Ambiente de produção
                    ]);
                    
                    Log::info('NFe emitida com sucesso', [
                        'venda_id' => $venda->id,
                        'response' => $data
                    ]);
                    
                    return response()->json([
                        'success' => true,
                        'message' => 'NFe emitida com sucesso!',
                        'data' => $data,
                        'pdf_url' => $data['pdf_url'] ?? null,
                        'venda_id' => $venda->id
                    ]);
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => $data['message'] ?? 'Erro ao emitir NFe'
                    ], 400);
                }
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro de comunicação com o microserviço'
                ], 500);
            }
            
        } catch (\Exception $e) {
            Log::error('Erro ao emitir NFe: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor: ' . $e->getMessage()
            ], 500);
        }
    }

    public function emitirDireto($venda)
    {
        try {
            Log::info('=== INÍCIO DO EMITIR DIRETO ===', [
                'venda_tipo' => gettype($venda),
                'venda_valor' => is_object($venda) ? $venda->id : $venda,
                'venda_classe' => is_object($venda) ? get_class($venda) : 'não é objeto'
            ]);
            
            // Se $venda é um ID, buscar a venda. Se já é um objeto, usar diretamente
            if (is_numeric($venda)) {
                $venda = Venda::with(['cliente', 'itens.produto'])
                    ->where('credencial_id', auth()->user()->credencial_id)
                    ->findOrFail($venda);
                Log::info('Venda buscada por ID', ['venda_id' => $venda->id]);
            } else {
                // Se já é um objeto, apenas carregar os relacionamentos
                $venda->load(['cliente', 'itens.produto']);
                Log::info('Venda carregada como objeto', ['venda_id' => $venda->id]);
            }
            
            // Verificar se todos os produtos têm os campos obrigatórios para NFe
            $produtosSemDados = [];
            foreach ($venda->itens as $item) {
                $produto = $item->produto;
                $camposFaltando = [];
                
                if (empty($produto->ncm)) {
                    $camposFaltando[] = 'NCM';
                }
                if (empty($produto->cfop)) {
                    $camposFaltando[] = 'CFOP';
                }
                if (empty($produto->unidade)) {
                    $camposFaltando[] = 'Unidade';
                }
                
                if (!empty($camposFaltando)) {
                    $produtosSemDados[] = [
                        'nome' => $produto->nome,
                        'campos' => $camposFaltando
                    ];
                }
            }
            
            if (!empty($produtosSemDados)) {
                $mensagem = "Para emitir NFe, os seguintes campos devem estar preenchidos conforme legislação:\n\n";
                foreach ($produtosSemDados as $produto) {
                    $mensagem .= "• Produto: {$produto['nome']}\n";
                    $mensagem .= "  Campos faltando: " . implode(', ', $produto['campos']) . "\n\n";
                }
                $mensagem .= "Acesse o cadastro de produtos e preencha os campos NCM, CFOP e Unidade para todos os produtos da venda.";
                
                return [
                    'sucessoNfe' => false,
                    'mensagem' => $mensagem
                ];
            }
            
            // URL do microserviço
            $microservicoUrl = env('MICROSERVICO_NFE_URL', 'https://31.97.245.161');
            
            // Buscar dados da credencial
            $credencial = auth()->user()->credencial;
            
            // Dados para envio
            $dados = [
                'venda_id' => $venda->id,
                'id' => $venda->id,
                'numero_venda' => $venda->numero_venda,
                'cnpj' => preg_replace('/\D/', '', $credencial->cnpj), // Remove formatação
                'razao_social' => $credencial->razao_social,
                'nome_fantasia' => $credencial->nome_fantasia,
                'inscricao_estadual' => $credencial->inscricao_estadual,
                'inscricao_municipal' => $credencial->inscricao_municipal,
                'cnae' => $credencial->cnae,
                'telefone' => $credencial->telefone,
                'endereco' => [
            'logradouro' => $credencial->logradouro,
            'numero' => $credencial->numero,
            'complemento' => $credencial->complemento,
            'bairro' => $credencial->bairro,
            'municipio' => $credencial->municipio,
            'uf' => $credencial->uf,
            'cep' => $credencial->cep,
            'pais' => $credencial->pais,
                    'codigo_ibge' => $credencial->codigo_ibge
                ],
                'cliente' => [
                    'nome' => $venda->cliente->nome,
                    'cpf_cnpj' => preg_replace('/\D/', '', $venda->cliente->cpf_cnpj), // Remove formatação
                    'ie' => $venda->cliente->ie ?? null, // Adicionar IE do cliente
                    'endereco' => $venda->cliente->endereco,
                    'numero' => $venda->cliente->numero,
                    'complemento' => $venda->cliente->complemento,
                    'bairro' => $venda->cliente->bairro,
                    'municipio' => $venda->cliente->cidade, // Corrigido: cidade -> municipio
                    'estado' => $venda->cliente->estado,
                    'cep' => $venda->cliente->cep,
                    'telefone' => $venda->cliente->telefone,
                    'email' => $venda->cliente->email
                ],
                'itens' => $venda->itens->map(function($item) {
                    return [
                        'produto_id' => $item->produto_id,
                        'nome' => $item->produto->nome,
                        'quantidade' => $item->quantidade,
                        'preco_unitario' => $item->preco_unitario,
                        'subtotal' => $item->subtotal,
                        'ncm' => $item->produto->ncm,
                        'cfop' => $item->produto->cfop,
                        'unidade' => $item->produto->unidade
                    ];
                })->toArray(),
                'valor_total' => $venda->valor_total,
                'desconto_valor' => $venda->desconto_valor,
                'tipo_pagamento' => $venda->tipo_pagamento
            ];
            
            // Log para debug
            Log::info('Dados enviados para o microserviço (emitirDireto):', [
                'venda_id' => $venda->id,
                'cnpj' => $dados['cnpj'],
                'razao_social' => $dados['razao_social'],
                'cliente_cpf_cnpj' => $dados['cliente']['cpf_cnpj']
            ]);
            
            // Log da URL completa
            $urlCompleta = $microservicoUrl . '/api/emitir-nfe';
            Log::info('URL completa do microserviço (emitirDireto):', [
                'url' => $urlCompleta,
                'microservico_url_env' => env('MICROSERVICO_NFE_URL'),
                'microservico_url_default' => 'http://localhost:8001'
            ]);
            
            // Faz a requisição para o microserviço
            $response = Http::timeout(30)->post($urlCompleta, $dados);
            
            // Log detalhado da resposta
            Log::info('Resposta do microserviço (emitirDireto):', [
                'status_code' => $response->status(),
                'successful' => $response->successful(),
                'body' => $response->body(),
                'headers' => $response->headers(),
                'url' => $urlCompleta
            ]);
            
            if ($response->successful()) {
                $data = $response->json();
                
                if ($data['success']) {
                    // Marca a venda como tendo NFe emitida e salva os dados
                    $venda->update([
                        'nfe_emitida' => true,
                        'nfe_chave' => $data['chave'] ?? null,
                        'nfe_protocolo' => $data['protocolo'] ?? null,
                        'nfe_ambiente' => 1 // Ambiente de produção
                    ]);
                    
                    return [
                        'sucessoNfe' => true,
                        'mensagem' => 'NFe emitida com sucesso!',
                        'chave' => $data['chave'] ?? null,
                        'protocolo' => $data['protocolo'] ?? null,
                        'pdf_url' => $data['pdf_url'] ?? null
                    ];
                } else {
                    return [
                        'sucessoNfe' => false,
                        'mensagem' => $data['message'] ?? 'Erro ao emitir NFe'
                    ];
                }
            } else {
                return [
                    'sucessoNfe' => false,
                    'mensagem' => 'Erro de comunicação com o microserviço'
                ];
            }
            
        } catch (\Exception $e) {
            Log::error('Erro ao emitir NFe: ' . $e->getMessage());
            return [
                'sucessoNfe' => false,
                'mensagem' => 'Erro interno do servidor: ' . $e->getMessage()
            ];
        }
    }

    public function baixarNfePdf(Venda $venda)
    {
        try {
            Log::info('=== INÍCIO DO DOWNLOAD DE PDF DA VENDA ===', [
                'venda_id' => $venda->id,
                'nfe_emitida' => $venda->nfe_emitida,
                'timestamp' => now()->toISOString()
            ]);

            // Verificar se a NFe foi emitida
            if (!$venda->nfe_emitida) {
                Log::warning('Tentativa de baixar PDF de NFe não emitida', [
                    'venda_id' => $venda->id
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'NFe não foi emitida para esta venda'
                ], 400);
            }

            // URL do microserviço
            $microservicoUrl = env('MICROSERVICO_NFE_URL', 'https://31.97.245.161');
            $urlCompleta = $microservicoUrl . '/api/nfe/danfe/' . $venda->id;
            
            Log::info('Configuração do download do PDF:', [
                'microservico_url' => $microservicoUrl,
                'url_completa' => $urlCompleta,
                'venda_id' => $venda->id
            ]);
            
            // Faz a requisição para baixar o PDF da VPS
            Log::info('Iniciando requisição HTTP para PDF...');
            $response = Http::timeout(30)->get($urlCompleta);
            
            Log::info('Resposta da VPS para PDF:', [
                'status_code' => $response->status(),
                'successful' => $response->successful(),
                'body_size' => strlen($response->body()),
                'headers' => $response->headers()
            ]);
            
            if ($response->successful()) {
                Log::info('PDF baixado com sucesso da VPS', [
                    'venda_id' => $venda->id,
                    'content_type' => $response->header('Content-Type'),
                    'body_size' => strlen($response->body())
                ]);
                
                return response($response->body(), 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'attachment; filename="danfe_' . $venda->id . '.pdf"'
                ]);
            } else {
                Log::error('Erro na resposta da VPS para PDF', [
                    'venda_id' => $venda->id,
                    'status_code' => $response->status(),
                    'response_body' => $response->body()
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao baixar PDF da NFe - Status: ' . $response->status()
                ], 500);
            }
            
        } catch (\Exception $e) {
            Log::error('Exceção ao baixar PDF da NFe', [
                'venda_id' => $venda->id,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Métodos removidos - agora usando PDF do microserviço
     * 
     * Os métodos gerarDanfeOficial() e gerarPdfBasico() foram removidos
     * porque agora o sistema principal baixa o PDF diretamente do microserviço
     * ao invés de tentar gerar localmente.
     */

    /**
     * Método removido - não é mais necessário
     * 
     * O método extrairDadosNFe() foi removido porque agora o sistema principal
     * baixa o PDF diretamente do microserviço ao invés de tentar extrair dados
     * do XML localmente.
     */

    /**
     * Método removido - não é mais necessário
     * 
     * O método copiarXmlDoMicroservico() foi removido porque agora o sistema principal
     * baixa o PDF diretamente do microserviço ao invés de tentar copiar XMLs localmente.
     */

    /**
     * Baixa o XML da NFe gerada.
     */
    public function baixarNfeXml(Venda $venda)
    {
        $xmlPath = storage_path('app/nfe/nfe_' . $venda->id . '.xml');
        if (!file_exists($xmlPath)) {
            return back()->withErrors(['nfe' => 'XML da NFe não encontrado.']);
        }
        return response()->download($xmlPath, 'nfe_' . $venda->id . '.xml');
    }

    /**
     * Baixa o DANFE oficial da NFe diretamente do microserviço.
     */
    public function baixarDanfeOficial(Venda $venda)
    {
        try {
            Log::info('=== INÍCIO DO DOWNLOAD DE DANFE OFICIAL ===', [
                'venda_id' => $venda->id,
                'nfe_emitida' => $venda->nfe_emitida,
                'timestamp' => now()->toISOString()
            ]);

            // Verificar se a NFe foi emitida
            if (!$venda->nfe_emitida) {
                Log::warning('Tentativa de baixar DANFE de NFe não emitida', [
                    'venda_id' => $venda->id
                ]);
                
                return back()->withErrors(['nfe' => 'NFe não foi emitida para esta venda']);
            }

            // URL do microserviço
            $microservicoUrl = env('MICROSERVICO_NFE_URL', 'https://31.97.245.161');
            $urlCompleta = $microservicoUrl . '/api/nfe/danfe/' . $venda->id;
            
            Log::info('Configuração do download do DANFE oficial:', [
                'microservico_url' => $microservicoUrl,
                'url_completa' => $urlCompleta,
                'venda_id' => $venda->id
            ]);
            
            // Faz a requisição para o microserviço
            Log::info('Iniciando requisição HTTP para DANFE oficial...');
            $response = Http::timeout(30)->get($urlCompleta);
            
            Log::info('Resposta da VPS para DANFE oficial:', [
                'status_code' => $response->status(),
                'successful' => $response->successful(),
                'body_size' => strlen($response->body()),
                'headers' => $response->headers()
            ]);
            
            if ($response->successful()) {
                Log::info('DANFE oficial baixado com sucesso da VPS', [
                    'venda_id' => $venda->id,
                    'content_type' => $response->header('Content-Type'),
                    'body_size' => strlen($response->body())
                ]);
                
                return response($response->body(), 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'attachment; filename="danfe_' . $venda->id . '.pdf"'
                ]);
            } else {
                Log::error('Erro na resposta da VPS para DANFE oficial', [
                    'venda_id' => $venda->id,
                    'status_code' => $response->status(),
                    'response_body' => $response->body()
                ]);
                
                return back()->withErrors(['nfe' => 'Erro ao baixar DANFE oficial - Status: ' . $response->status()]);
            }
            
        } catch (\Exception $e) {
            Log::error('Exceção ao baixar DANFE oficial', [
                'venda_id' => $venda->id,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return back()->withErrors(['nfe' => 'Erro interno do servidor: ' . $e->getMessage()]);
        }
    }

    /**
     * Envia a NFe por e-mail para o cliente.
     */
    public function enviarNfePorEmail(Request $request, Venda $venda)
    {
        try {
            $emailPara = $request->input('email_para');
            
            // Buscar a credencial ativa
            $credencial = \App\Models\Credencial::where('ativo', true)->first();
            if (!$credencial) {
                return response()->json(['success' => false, 'message' => 'Credencial não encontrada']);
            }
            
            // Buscar o cliente
            $cliente = $venda->cliente;
            if (!$cliente) {
                return response()->json(['success' => false, 'message' => 'Cliente não encontrado']);
            }
            
            // Buscar os itens da venda
            $itens = $venda->itens;
            
            // Buscar dados da NFe se existir
            $nfeData = null;
            if ($venda->nfe_chave) {
                $nfeData = [
                    'chave' => $venda->nfe_chave,
                    'protocolo' => $venda->nfe_protocolo,
                    'ambiente' => $venda->nfe_ambiente ?? 2
                ];
            }
            
            $data = [
                'venda' => $venda,
                'credencial' => $credencial,
                'cliente' => $cliente,
                'itens' => $itens,
                'nfeData' => $nfeData
            ];
            
            // Gerar PDF da NFe
            $pdf = \PDF::loadView('documents.nfe', $data)->output();
            
            // Enviar email com o PDF da NFe
            Mail::to($emailPara)->send(new \App\Mail\DocumentMail(
                $pdf, 
                'nfe_' . $venda->id . '.pdf', 
                'Sua Nota Fiscal Eletrônica - Venda #' . $venda->numero_venda
            ));
            
            // Se existir XML, enviar em um segundo email
            $xmlPath = storage_path('app/nfe/nfe_' . $venda->id . '.xml');
            if (file_exists($xmlPath)) {
                $xmlContent = file_get_contents($xmlPath);
                Mail::to($emailPara)->send(new \App\Mail\DocumentMail(
                    $xmlContent,
                    'nfe_' . $venda->id . '.xml',
                    'XML da Nota Fiscal Eletrônica - Venda #' . $venda->numero_venda
                ));
            }
            
            return response()->json(['success' => true, 'message' => 'NFe enviada por e-mail com sucesso!']);
        } catch (\Exception $e) {
            Log::error('Erro ao enviar NFe por email: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Erro ao enviar NFe por email: ' . $e->getMessage()]);
        }
    }

    /**
     * Baixa o PDF da NFe diretamente da VPS.
     */
    public function baixarNfePdfDireto($vendaId)
    {
        Log::info('=== INÍCIO DO DOWNLOAD DE PDF ===', [
            'venda_id' => $vendaId,
            'timestamp' => now()->toISOString()
        ]);

        try {
            // URL do microserviço
            $microservicoUrl = env('MICROSERVICO_NFE_URL', 'https://31.97.245.161');
            $urlCompleta = $microservicoUrl . '/api/nfe/danfe/' . $vendaId;
            
            Log::info('Configuração do download:', [
                'microservico_url' => $microservicoUrl,
                'url_completa' => $urlCompleta,
                'venda_id' => $vendaId
            ]);
            
            // Faz a requisição para baixar o PDF da VPS
            Log::info('Iniciando requisição HTTP...');
            $response = Http::timeout(30)->get($urlCompleta);
            
            Log::info('Resposta da VPS:', [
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
                    'Content-Disposition' => 'attachment; filename="danfe_' . $vendaId . '.pdf"'
                ]);
            } else {
                Log::error('Erro na resposta da VPS', [
                    'venda_id' => $vendaId,
                    'status_code' => $response->status(),
                    'response_body' => $response->body()
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao baixar PDF da NFe - Status: ' . $response->status()
                ], 500);
            }
            
        } catch (\Exception $e) {
            Log::error('Exceção ao baixar PDF da NFe', [
                'venda_id' => $vendaId,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Baixa o XML da NFe diretamente da VPS.
     */
    public function baixarNfeXmlDireto($vendaId)
    {
        Log::info('=== INÍCIO DO DOWNLOAD DE XML ===', [
            'venda_id' => $vendaId,
            'timestamp' => now()->toISOString()
        ]);

        try {
            // URL do microserviço
            $microservicoUrl = env('MICROSERVICO_NFE_URL', 'https://31.97.245.161');
            $urlCompleta = $microservicoUrl . '/api/nfe/xml/' . $vendaId;
            
            Log::info('Configuração do download XML:', [
                'microservico_url' => $microservicoUrl,
                'url_completa' => $urlCompleta,
                'venda_id' => $vendaId
            ]);
            
            // Faz a requisição para baixar o XML da VPS
            Log::info('Iniciando requisição HTTP para XML...');
            $response = Http::timeout(30)->get($urlCompleta);
            
            Log::info('Resposta da VPS para XML:', [
                'status_code' => $response->status(),
                'successful' => $response->successful(),
                'body_size' => strlen($response->body()),
                'headers' => $response->headers()
            ]);
            
            if ($response->successful()) {
                Log::info('XML baixado com sucesso da VPS', [
                    'venda_id' => $vendaId,
                    'content_type' => $response->header('Content-Type'),
                    'body_size' => strlen($response->body())
                ]);
                
                return response($response->body(), 200, [
                    'Content-Type' => 'application/xml',
                    'Content-Disposition' => 'attachment; filename="nfe_' . $vendaId . '.xml"'
                ]);
            } else {
                Log::error('Erro na resposta da VPS para XML', [
                    'venda_id' => $vendaId,
                    'status_code' => $response->status(),
                    'response_body' => $response->body()
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao baixar XML da NFe - Status: ' . $response->status()
                ], 500);
            }
            
        } catch (\Exception $e) {
            Log::error('Exceção ao baixar XML da NFe', [
                'venda_id' => $vendaId,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Emite NFe para Ordem de Serviço (serviço de manutenção de celular).
     */
    public function emitirNFeServico($ordemServico)
    {
        try {
            // Buscar dados da credencial
            $credencial = auth()->user()->credencial;
            
            if (!$credencial) {
                return [
                    'success' => false,
                    'message' => 'Credencial não encontrada'
                ];
            }

            // URL do microserviço
            $microservicoUrl = env('MICROSERVICO_NFE_URL', 'https://31.97.245.161');
            
            // Dados para envio (NFe de serviço)
            $dados = [
                'tipo' => 'servico',
                'ordem_servico_id' => $ordemServico->id,
                'numero_ordem' => $ordemServico->id,
                'cnpj' => preg_replace('/\D/', '', $credencial->cnpj),
                'razao_social' => $credencial->razao_social,
                'nome_fantasia' => $credencial->nome_fantasia,
                'inscricao_estadual' => $credencial->inscricao_estadual,
                'inscricao_municipal' => $credencial->inscricao_municipal,
                'cnae' => $credencial->cnae,
                'telefone' => $credencial->telefone,
                'endereco' => [
                    'logradouro' => $credencial->logradouro,
                    'numero' => $credencial->numero,
                    'complemento' => $credencial->complemento,
                    'bairro' => $credencial->bairro,
                    'municipio' => $credencial->municipio,
                    'uf' => $credencial->uf,
                    'cep' => $credencial->cep,
                    'pais' => $credencial->pais,
                    'codigo_ibge' => $credencial->codigo_ibge
                ],
                'cliente' => [
                    'nome' => $ordemServico->cliente->nome,
                    'cpf_cnpj' => preg_replace('/\D/', '', $ordemServico->cliente->cpf_cnpj),
                    'ie' => $ordemServico->cliente->ie ?? null, // Adicionar IE do cliente
                    'endereco' => $ordemServico->cliente->endereco,
                    'numero' => $ordemServico->cliente->numero,
                    'complemento' => $ordemServico->cliente->complemento,
                    'bairro' => $ordemServico->cliente->bairro,
                    'cidade' => $ordemServico->cliente->cidade,
                    'estado' => $ordemServico->cliente->estado,
                    'cep' => $ordemServico->cliente->cep,
                    'telefone' => $ordemServico->cliente->telefone,
                    'email' => $ordemServico->cliente->email
                ],
                'servico' => [
                    'descricao' => $ordemServico->descricao_servico,
                    'valor' => $ordemServico->orcamento,
                    'observacoes' => $ordemServico->observacoes
                ],
                'valor_total' => $ordemServico->orcamento
            ];

            // Log para debug
            Log::info('Dados enviados para NFe de serviço:', [
                'ordem_servico_id' => $ordemServico->id,
                'cnpj' => $dados['cnpj'],
                'razao_social' => $dados['razao_social'],
                'cliente_cpf_cnpj' => $dados['cliente']['cpf_cnpj'],
                'cliente_ie' => $dados['cliente']['ie'], // Log da IE do cliente
                'valor_servico' => $dados['servico']['valor']
            ]);

            // URL completa
            $urlCompleta = $microservicoUrl . '/api/emitir-nfe-servico';
            Log::info('URL completa para NFe de serviço:', ['url' => $urlCompleta]);

            // Faz a requisição para o microserviço
            $response = Http::timeout(30)->post($urlCompleta, $dados);

            // Log detalhado da resposta
            Log::info('Resposta do microserviço para NFe de serviço:', [
                'status_code' => $response->status(),
                'successful' => $response->successful(),
                'body' => $response->body()
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if ($data['success']) {
                    Log::info('NFe de serviço emitida com sucesso', [
                        'ordem_servico_id' => $ordemServico->id,
                        'chave' => $data['data']['chave'] ?? 'N/A'
                    ]);
                    
                    return [
                        'success' => true,
                        'message' => 'NFe de serviço emitida com sucesso!',
                        'data' => $data['data'],
                        'temporaria' => isset($data['data']['temporaria']) && $data['data']['temporaria']
                    ];
                } else {
                    Log::error('Erro na resposta do microserviço para NFe de serviço', [
                        'ordem_servico_id' => $ordemServico->id,
                        'message' => $data['message'] ?? 'Erro desconhecido'
                    ]);
                    
                    return [
                        'success' => false,
                        'message' => $data['message'] ?? 'Erro ao emitir NFe de serviço'
                    ];
                }
            } else {
                Log::error('Erro HTTP na emissão de NFe de serviço', [
                    'ordem_servico_id' => $ordemServico->id,
                    'status_code' => $response->status(),
                    'response_body' => $response->body()
                ]);
                
                // VPS offline - gerar NFe local temporária
                Log::info('VPS offline, gerando NFe local temporária', [
                    'ordem_servico_id' => $ordemServico->id
                ]);
                
                return $this->gerarNFeLocalTemporaria($ordemServico, $dados);
            }
            
        } catch (\Exception $e) {
            Log::error('Exceção ao emitir NFe de serviço', [
                'ordem_servico_id' => $ordemServico->id,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            // VPS offline - gerar NFe local temporária
            Log::info('VPS offline (exceção), gerando NFe local temporária', [
                'ordem_servico_id' => $ordemServico->id
            ]);
            
            return $this->gerarNFeLocalTemporaria($ordemServico, $dados);
        }
    }

    /**
     * Gera NFe local temporária quando VPS está offline.
     */
    private function gerarNFeLocalTemporaria($ordemServico, $dados)
    {
        try {
            $ordemServicoId = $ordemServico->id;
            
            // Gerar chave temporária
            $chaveTemporaria = '312507' . str_pad($dados['cnpj'], 14, '0', STR_PAD_LEFT) . '55' . str_pad($ordemServicoId, 8, '0', STR_PAD_LEFT) . '01';
            
            // Gerar XML básico
            $xml = $this->gerarXmlTemporario($dados, $chaveTemporaria);
            
            // Salvar XML
            $xmlPath = storage_path('app/nfe/nfe_' . $ordemServicoId . '.xml');
            file_put_contents($xmlPath, $xml);
            
            // Gerar PDF básico
            $pdfContent = $this->gerarPdfTemporario($dados, $chaveTemporaria);
            $pdfPath = storage_path('app/nfe/nfe_' . $ordemServicoId . '.pdf');
            file_put_contents($pdfPath, $pdfContent);
            
            Log::info('NFe local temporária gerada com sucesso', [
                'ordem_servico_id' => $ordemServicoId,
                'chave_temporaria' => $chaveTemporaria,
                'xml_path' => $xmlPath,
                'pdf_path' => $pdfPath
            ]);
            
            return [
                'success' => true,
                'message' => 'NFe de serviço gerada localmente (VPS offline)',
                'data' => [
                    'chave' => $chaveTemporaria,
                    'protocolo' => 'NFe gerada localmente - VPS offline',
                    'xml' => $xml,
                    'temporaria' => true
                ]
            ];
            
        } catch (\Exception $e) {
            Log::error('Erro ao gerar NFe local temporária', [
                'ordem_servico_id' => $ordemServico->id,
                'error' => $e->getMessage()
            ]);
            
            return [
                'success' => false,
                'message' => 'Erro ao gerar NFe local: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Gera XML temporário para NFe local.
     */
    private function gerarXmlTemporario($dados, $chave)
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>
<NFe xmlns="http://www.portalfiscal.inf.br/nfe">
    <infNFe versao="4.00" Id="NFe' . $chave . '">
        <ide>
            <cUF>31</cUF>
            <cNF>' . str_pad($dados['ordem_servico_id'], 8, '0', STR_PAD_LEFT) . '</cNF>
            <natOp>SERVIÇO DE MANUTENÇÃO DE CELULAR</natOp>
            <mod>55</mod>
            <serie>1</serie>
            <nNF>' . $dados['ordem_servico_id'] . '</nNF>
            <dhEmi>' . date('Y-m-d\TH:i:sP') . '</dhEmi>
            <tpNF>1</tpNF>
            <idDest>1</idDest>
            <cMunFG>3127701</cMunFG>
            <tpImp>1</tpImp>
            <tpEmis>1</tpEmis>
            <cDV>1</cDV>
            <tpAmb>1</tpAmb>
            <finNFe>1</finNFe>
            <indFinal>1</indFinal>
            <indPres>1</indPres>
            <procEmi>0</procEmi>
            <verProc>1.0</verProc>
        </ide>
        <emit>
            <CNPJ>' . $dados['cnpj'] . '</CNPJ>
            <xNome>' . htmlspecialchars($dados['razao_social']) . '</xNome>
            <xFant>' . htmlspecialchars($dados['nome_fantasia']) . '</xFant>
            <enderEmit>
                <xLgr>' . htmlspecialchars($dados['endereco']['logradouro']) . '</xLgr>
                <nro>' . $dados['endereco']['numero'] . '</nro>
                <xBairro>' . htmlspecialchars($dados['endereco']['bairro']) . '</xBairro>
                <cMun>3127701</cMun>
                <xMun>' . htmlspecialchars($dados['endereco']['municipio']) . '</xMun>
                <UF>' . $dados['endereco']['uf'] . '</UF>
                <CEP>' . preg_replace('/\D/', '', $dados['endereco']['cep']) . '</CEP>
                <cPais>1058</cPais>
                <xPais>Brasil</xPais>
                <fone>' . preg_replace('/\D/', '', $dados['telefone']) . '</fone>
            </enderEmit>
            <IE>' . $dados['inscricao_estadual'] . '</IE>
            <CRT>1</CRT>
        </emit>
        <dest>
            <CPF>' . $dados['cliente']['cpf_cnpj'] . '</CPF>
            <xNome>' . htmlspecialchars($dados['cliente']['nome']) . '</xNome>
            <enderDest>
                <xLgr>' . htmlspecialchars($dados['cliente']['endereco']) . '</xLgr>
                <nro>' . $dados['cliente']['numero'] . '</nro>
                <xBairro>' . htmlspecialchars($dados['cliente']['bairro']) . '</xBairro>
                <cMun>3127701</cMun>
                <xMun>Governador Valadares</xMun>
                <UF>' . $dados['cliente']['estado'] . '</UF>
                <CEP>' . preg_replace('/\D/', '', $dados['cliente']['cep']) . '</CEP>
                <cPais>1058</cPais>
                <xPais>Brasil</xPais>
                <fone>' . preg_replace('/\D/', '', $dados['cliente']['telefone']) . '</fone>
            </enderDest>
            <indIEDest>9</indIEDest>
            <email>' . $dados['cliente']['email'] . '</email>
        </dest>
        <det nItem="1">
            <prod>
                <cProd>001</cProd>
                <cEAN>SEM GTIN</cEAN>
                <xProd>' . htmlspecialchars($dados['servico']['descricao']) . '</xProd>
                <NCM>00000000</NCM>
                <CFOP>5932</CFOP>
                <uCom>UN</uCom>
                <qCom>1</qCom>
                <vUnCom>' . number_format($dados['servico']['valor'], 2, '.', '') . '</vUnCom>
                <vProd>' . number_format($dados['servico']['valor'], 2, '.', '') . '</vProd>
                <cEANTrib>SEM GTIN</cEANTrib>
                <uTrib>UN</uTrib>
                <qTrib>1</qTrib>
                <vUnTrib>' . number_format($dados['servico']['valor'], 2, '.', '') . '</vUnTrib>
                <indTot>1</indTot>
            </prod>
            <imposto>
                <ICMS>
                    <ICMSSN102>
                        <orig>0</orig>
                        <CSOSN>102</CSOSN>
                    </ICMSSN102>
                </ICMS>
                <PIS>
                    <PISNT>
                        <CST>04</CST>
                    </PISNT>
                </PIS>
                <COFINS>
                    <COFINSNT>
                        <CST>04</CST>
                    </COFINSNT>
                </COFINS>
            </imposto>
        </det>
        <total>
            <ICMSTot>
                <vBC>0.00</vBC>
                <vICMS>0.00</vICMS>
                <vICMSDeson>0.00</vICMSDeson>
                <vFCP>0.00</vFCP>
                <vBCST>0.00</vBCST>
                <vST>0.00</vST>
                <vFCPST>0.00</vFCPST>
                <vFCPSTRet>0.00</vFCPSTRet>
                <vProd>' . number_format($dados['servico']['valor'], 2, '.', '') . '</vProd>
                <vFrete>0.00</vFrete>
                <vSeg>0.00</vSeg>
                <vDesc>0.00</vDesc>
                <vII>0.00</vII>
                <vIPI>0.00</vIPI>
                <vIPIDevol>0.00</vIPIDevol>
                <vPIS>0.00</vPIS>
                <vCOFINS>0.00</vCOFINS>
                <vOutro>0.00</vOutro>
                <vNF>' . number_format($dados['servico']['valor'], 2, '.', '') . '</vNF>
            </ICMSTot>
        </total>
        <transp>
            <modFrete>9</modFrete>
        </transp>
        <pag>
            <detPag>
                <indPag>0</indPag>
                <tPag>01</tPag>
                <vPag>' . number_format($dados['servico']['valor'], 2, '.', '') . '</vPag>
            </detPag>
        </pag>
    </infNFe>
</NFe>';
        
        return $xml;
    }

    /**
     * Gera PDF temporário para NFe local.
     */
    private function gerarPdfTemporario($dados, $chave)
    {
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>DANFE - NFe de Serviço</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
                .title { font-size: 18px; font-weight: bold; }
                .info { margin: 10px 0; }
                .info strong { display: inline-block; width: 150px; }
                .warning { background-color: #fff3cd; border: 1px solid #ffeaa7; padding: 10px; margin: 10px 0; border-radius: 5px; }
                .warning strong { color: #856404; }
                table { width: 100%; border-collapse: collapse; margin: 20px 0; }
                th, td { border: 1px solid #000; padding: 8px; text-align: left; }
                th { background-color: #f0f0f0; }
                .footer { margin-top: 30px; text-align: center; font-size: 10px; }
            </style>
        </head>
        <body>
            <div class="header">
                <div class="title">DANFE - Documento Auxiliar da Nota Fiscal Eletrônica</div>
                <div>NFe de Serviço - Ordem #' . $dados['ordem_servico_id'] . '</div>
                <div>Chave de Acesso: ' . $chave . '</div>
            </div>
            
            <div class="warning">
                <strong>⚠️ ATENÇÃO:</strong> Esta é uma NFe temporária gerada localmente devido à VPS estar offline.
                Para obter a NFe oficial, aguarde a VPS voltar online e reemita a NFe.
            </div>
            
            <div class="info">
                <strong>Emitente:</strong> ' . htmlspecialchars($dados['razao_social']) . ' - CNPJ: ' . $dados['cnpj'] . '
            </div>
            
            <div class="info">
                <strong>Destinatário:</strong> ' . htmlspecialchars($dados['cliente']['nome']) . ' - CPF: ' . $dados['cliente']['cpf_cnpj'] . '
            </div>
            
            <div class="info">
                <strong>Data de Emissão:</strong> ' . date('d/m/Y H:i:s') . '
            </div>
            
            <div class="info">
                <strong>Natureza da Operação:</strong> SERVIÇO DE MANUTENÇÃO DE CELULAR
            </div>
            
            <table>
                <tr>
                    <th>Descrição do Serviço</th>
                    <th>Qtd</th>
                    <th>Valor Unit.</th>
                    <th>Valor Total</th>
                </tr>
                <tr>
                    <td>' . htmlspecialchars($dados['servico']['descricao']) . '</td>
                    <td>1</td>
                    <td>R$ ' . number_format($dados['servico']['valor'], 2, ',', '.') . '</td>
                    <td>R$ ' . number_format($dados['servico']['valor'], 2, ',', '.') . '</td>
                </tr>
            </table>
            
            <div class="info">
                <strong>Valor Total da Nota:</strong> R$ ' . number_format($dados['servico']['valor'], 2, ',', '.') . '
            </div>
            
            <div class="footer">
                <p>Este é um documento auxiliar temporário da Nota Fiscal Eletrônica.</p>
                <p>NFe gerada localmente - VPS offline</p>
                <p>Para verificar a autenticidade da NFe oficial, acesse: www.nfe.fazenda.gov.br</p>
            </div>
        </body>
        </html>';
        
        // Gerar PDF usando Dompdf
        if (class_exists('Dompdf\Dompdf')) {
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();
            return $dompdf->output();
        } else {
            // Fallback: retornar HTML
            return $html;
        }
    }

    /**
     * Baixa o PDF da NFe local (arquivo gerado localmente).
     */
    public function baixarNfePdfLocal($ordemId)
    {
        Log::info('=== DOWNLOAD DE PDF LOCAL ===', [
            'ordem_id' => $ordemId,
            'timestamp' => now()->toISOString()
        ]);

        try {
            $pdfPath = storage_path('app/nfe/nfe_' . $ordemId . '.pdf');
            
            Log::info('Verificando arquivo PDF local:', [
                'ordem_id' => $ordemId,
                'pdf_path' => $pdfPath,
                'exists' => file_exists($pdfPath)
            ]);
            
            if (!file_exists($pdfPath)) {
                Log::error('PDF local não encontrado', [
                    'ordem_id' => $ordemId,
                    'pdf_path' => $pdfPath
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'PDF da NFe não encontrado localmente'
                ], 404);
            }
            
            $pdfContent = file_get_contents($pdfPath);
            
            Log::info('PDF local encontrado e lido', [
                'ordem_id' => $ordemId,
                'file_size' => strlen($pdfContent),
                'pdf_path' => $pdfPath
            ]);
            
            return response($pdfContent, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="danfe_ordem_' . $ordemId . '.pdf"'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erro ao baixar PDF local', [
                'ordem_id' => $ordemId,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Baixa o XML da NFe local (arquivo gerado localmente).
     */
    public function baixarNfeXmlLocal($ordemId)
    {
        Log::info('=== DOWNLOAD DE XML LOCAL ===', [
            'ordem_id' => $ordemId,
            'timestamp' => now()->toISOString()
        ]);

        try {
            $xmlPath = storage_path('app/nfe/nfe_' . $ordemId . '.xml');
            
            Log::info('Verificando arquivo XML local:', [
                'ordem_id' => $ordemId,
                'xml_path' => $xmlPath,
                'exists' => file_exists($xmlPath)
            ]);
            
            if (!file_exists($xmlPath)) {
                Log::error('XML local não encontrado', [
                    'ordem_id' => $ordemId,
                    'xml_path' => $xmlPath
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'XML da NFe não encontrado localmente'
                ], 404);
            }
            
            $xmlContent = file_get_contents($xmlPath);
            
            Log::info('XML local encontrado e lido', [
                'ordem_id' => $ordemId,
                'file_size' => strlen($xmlContent),
                'xml_path' => $xmlPath
            ]);
            
            return response($xmlContent, 200, [
                'Content-Type' => 'application/xml',
                'Content-Disposition' => 'attachment; filename="nfe_ordem_' . $ordemId . '.xml"'
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erro ao baixar XML local', [
                'ordem_id' => $ordemId,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erro interno do servidor: ' . $e->getMessage()
            ], 500);
        }
    }
} 
