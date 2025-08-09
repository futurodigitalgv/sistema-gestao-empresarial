<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VendaController;
use App\Http\Controllers\FornecedorController;
use App\Http\Controllers\OrdemServicoController;
use App\Http\Controllers\RelatorioController;
use App\Http\Controllers\CredencialController;
use App\Http\Controllers\EtiquetaController;
use App\Http\Controllers\NFeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\CertificadoController;
use App\Http\Controllers\DevolucaoController;

Auth::routes(['register' => false, 'reset' => true]);

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/credenciais/cadastrar', [CredencialController::class, 'create'])->name('credenciais.create');
    Route::post('/credenciais', [CredencialController::class, 'store'])->name('credenciais.store');
    Route::get('/credenciais/{id}/boas-vindas', [CredencialController::class, 'boasVindas'])->name('credenciais.boas-vindas');
Route::get('/credenciais/{id}/planos', [CredencialController::class, 'planos'])->name('credenciais.planos');
Route::post('/credenciais/{id}/escolher-plano', [CredencialController::class, 'escolherPlano'])->name('credenciais.escolherPlano');
    Route::get('/credenciais/{id}/checkout/sucesso', [CredencialController::class, 'checkoutSuccess'])->name('credenciais.checkout.success');
    Route::get('/credenciais/{id}/status', [CredencialController::class, 'checkStatus'])->name('credenciais.status');
});

// Rotas que precisam apenas de autenticação (sem verificação de credencial ativa)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/credenciais/{id}/renovar', [CredencialController::class, 'renovar'])->name('credenciais.renovar');
    Route::post('/credenciais/{id}/checkout', [CredencialController::class, 'checkoutMercadoPago'])->name('credenciais.checkoutMercadoPago');
    Route::post('/credenciais/{id}/verificar-pagamento', [CredencialController::class, 'verificarPagamento'])->name('credenciais.verificarPagamento');
    Route::get('/credenciais/{id}/sucesso', [CredencialController::class, 'sucesso'])->name('credenciais.sucesso');
});

// Rotas que precisam de autenticação E credencial ativa
Route::middleware(['auth', 'credencial.ativo'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/vendas', [VendaController::class, 'index'])->name('vendas.index');
    Route::get('/vendas/lista', [VendaController::class, 'lista'])->name('vendas.lista');
    Route::get('/vendas/{vendaId}/download-danfe', [VendaController::class, 'downloadDanfe'])->name('vendas.download-danfe');
    Route::get('/ordens', [OrdemServicoController::class, 'index'])->name('ordens.index');
    Route::get('/relatorios', [RelatorioController::class, 'index'])->name('relatorios.index');
    Route::get('/relatorios/vendas', [RelatorioController::class, 'vendas'])->name('relatorios.vendas');
    Route::get('/relatorios/por-cliente', [RelatorioController::class, 'porCliente'])->name('relatorios.porCliente');
    Route::get('/relatorios/balanco-financeiro', [RelatorioController::class, 'balancoFinanceiro'])->name('relatorios.balancoFinanceiro');
    Route::get('/relatorios/produtos', [RelatorioController::class, 'produtos'])->name('relatorios.produtos');
    Route::get('/relatorios/produtos/pdf', [RelatorioController::class, 'produtosPdf'])->name('relatorios.produtos.pdf');
    Route::get('/relatorios/produtos-abaixo-minimo', [RelatorioController::class, 'produtosAbaixoMinimo'])->name('relatorios.produtosAbaixoMinimo');
    Route::get('/relatorios/produtos-abaixo-minimo/pdf', [RelatorioController::class, 'produtosAbaixoMinimoPdf'])->name('relatorios.produtosAbaixoMinimo.pdf');
    Route::get('/relatorios/produtos-maior-saida', [RelatorioController::class, 'produtosMaiorSaida'])->name('relatorios.produtosMaiorSaida');
    Route::get('/relatorios/produtos-maior-saida/pdf', [RelatorioController::class, 'produtosMaiorSaidaPdf'])->name('relatorios.produtosMaiorSaida.pdf');
    Route::get('/relatorios/produtos-parados', [RelatorioController::class, 'produtosParados'])->name('relatorios.produtosParados');
    Route::get('/relatorios/produtos-parados/pdf', [RelatorioController::class, 'produtosParadosPdf'])->name('relatorios.produtosParados.pdf');
});

// Webhook do Mercado Pago - Rota completamente separada
Route::post('/api/webhook/mercadopago', function() {
    return app(\App\Http\Controllers\WebhookController::class)->mercadopago(request());
})->withoutMiddleware([
    \App\Http\Middleware\VerifyCsrfToken::class,
    \App\Http\Middleware\Authenticate::class,
    \App\Http\Middleware\CredencialAtivaMiddleware::class
]);

// Webhook alternativo - Rota completamente separada
Route::post('/webhook/mercadopago/alt', function() {
    return app(\App\Http\Controllers\WebhookController::class)->mercadopago(request());
})->withoutMiddleware([
    \App\Http\Middleware\VerifyCsrfToken::class,
    \App\Http\Middleware\Authenticate::class,
    \App\Http\Middleware\CredencialAtivaMiddleware::class
]);

// Rota para processar retorno do Mercado Pago
Route::get('/credenciais/{id}/retorno-pagamento', [CredencialController::class, 'retornoPagamento'])->name('credenciais.retornoPagamento');

// Rota para verificação manual de pagamento
Route::post('/credenciais/{id}/verificar-manual', [CredencialController::class, 'verificarManual'])->name('credenciais.verificarManual');

// Rota de teste sem middleware auth
Route::get('/teste-sem-auth', function() {
    return response()->json(['message' => 'Rota sem auth funcionando']);
})->name('teste.semAuth');

// Rota de teste CSRF
Route::get('/teste-csrf', function() {
    return view('teste-csrf');
})->name('teste.csrf');

Route::middleware(['auth', 'credencial.ativo'])->group(function () {
    Route::get('/produtos/search', [\App\Http\Controllers\ProdutoController::class, 'search'])->name('produtos.search');
    Route::get('/produtos/{id}/etiqueta', [EtiquetaController::class, 'imprimir'])->name('produtos.etiqueta');
    Route::post('/produtos/etiquetas-multiplas', [EtiquetaController::class, 'imprimirMultiplas'])->name('produtos.etiquetas-multiplas');
    
    // Rotas de Clientes
    Route::post('/clientes', [\App\Http\Controllers\ClienteController::class, 'store'])->name('clientes.store');
    Route::get('/clientes/search', [\App\Http\Controllers\ClienteController::class, 'search'])->name('clientes.search');
    // Novas rotas de recurso para o módulo de Clientes
    Route::resource('clientes', App\Http\Controllers\ClienteController::class)->except(['create']);

    // Rotas de Vendas (Painel)
    Route::get('/vendas/searchClients', [VendaController::class, 'searchClients'])->name('vendas.searchClients');
    Route::post('/vendas', [VendaController::class, 'store'])->name('vendas.store');
    
    // Rota para buscar dados da venda (para verificar se tem NFe)
    Route::get('/vendas/{venda}/dados', [VendaController::class, 'getDadosVenda'])->name('vendas.dados');
    Route::post('/vendas/{venda}/cancelar', [VendaController::class, 'cancelar'])->name('vendas.cancelar');

    // Rotas para NFe
    Route::post('/nfe/consultar', [NFeController::class, 'consultar'])->name('nfe.consultar');
    Route::post('/nfe/importar', [NFeController::class, 'importar'])->name('nfe.importar');

    // Rotas para Geração de Documentos PDF
    Route::get('/vendas/{venda}/orcamento-pdf', [VendaController::class, 'gerarOrcamentoPdf'])->name('vendas.orcamento-pdf');
    Route::get('/vendas/{venda}/comprovante-pdf', [VendaController::class, 'gerarComprovantePdf'])->name('vendas.comprovante-pdf');

    // Nova rota para enviar PDF por e-mail
    Route::post('/vendas/{venda}/enviar-pdf-email', [VendaController::class, 'enviarPdfPorEmail'])->name('vendas.enviarPdfPorEmail');

    // Nova rota para acionar a impressão
    Route::get('/imprimir/etiqueta-unica/{id}', function($id) {
        return view('print', ['url' => route('produtos.etiqueta', $id)]);
    })->name('imprimir.etiqueta-unica');

    Route::get('/imprimir/etiquetas-multiplas', function(Request $request) {
        $productIds = implode(',', $request->query('produtos', []));
        return view('print', ['url' => route('produtos.etiquetas-multiplas', ['produtos' => $productIds])]);
    })->name('imprimir.etiquetas-multiplas');

    Route::get('/etiquetas/gerar', [App\Http\Controllers\ProdutoController::class, 'gerarEtiquetas'])->name('etiquetas.gerar');

    Route::resource('fornecedores', FornecedorController::class);
    Route::resource('produtos', ProdutoController::class);
    
    // Rotas para funcionalidades de estoque e NFe
    Route::post('/produtos/adicionar-estoque', [ProdutoController::class, 'adicionarEstoque'])->name('produtos.adicionar-estoque');
    Route::post('/produtos/consultar-nfe', [ProdutoController::class, 'consultarNFe'])->name('produtos.consultar-nfe');
    Route::post('/produtos/entrar-produto-nfe', [ProdutoController::class, 'entrarProdutoNFe'])->name('produtos.entrar-produto-nfe');
    Route::post('/produtos/entrar-todos-produtos-nfe', [ProdutoController::class, 'entrarTodosProdutosNFe'])->name('produtos.entrar-todos-produtos-nfe');

    Route::resource('ordens', OrdemServicoController::class)->parameters(['ordens' => 'ordemServico']);
    Route::get('ordens/{ordemServico}/imprimir-orcamento', [OrdemServicoController::class, 'imprimirOrcamento'])->name('ordens.imprimirOrcamento');
    Route::post('ordens/{ordemServico}/aprovar', [OrdemServicoController::class, 'aprovar'])->name('ordens.aprovar');
    Route::post('ordens/{ordemServico}/reprovar', [OrdemServicoController::class, 'reprovar'])->name('ordens.reprovar');
    Route::post('ordens/{ordemServico}/concluir', [OrdemServicoController::class, 'concluir'])->name('ordens.concluir');
    Route::post('ordens/{ordemServico}/forcar-gerar-nfe', [OrdemServicoController::class, 'forcarGerarNFe'])->name('ordens.forcarGerarNFe');
    Route::post('ordens/{ordemServico}/enviar-email', [OrdemServicoController::class, 'enviarOrcamentoPorEmail'])->name('ordens.enviarEmail');
    Route::post('ordens/{ordemServico}/pagamento', [OrdemServicoController::class, 'configurarPagamento'])->name('ordens.pagamento');

    // Novas rotas para exportação em PDF dos relatórios de vendas, por cliente e balanço financeiro
    Route::get('/relatorios/vendas/pdf', [RelatorioController::class, 'vendasPdf'])->name('relatorios.vendas.pdf');
    Route::get('/relatorios/por-cliente/pdf', [RelatorioController::class, 'porClientePdf'])->name('relatorios.porCliente.pdf');
    Route::get('/relatorios/balanco-financeiro/pdf', [RelatorioController::class, 'balancoFinanceiroPdf'])->name('relatorios.balancoFinanceiro.pdf');

    Route::get('/relatorios/clientes-frequentes', [RelatorioController::class, 'clientesFrequentes'])->name('relatorios.clientesFrequentes');
    Route::get('/relatorios/clientes-frequentes/pdf', [RelatorioController::class, 'clientesFrequentesPdf'])->name('relatorios.clientesFrequentes.pdf');

    // Relatório de Contas a Receber
    Route::get('/relatorios/contas-receber', [App\Http\Controllers\RelatorioController::class, 'contasReceber'])->name('relatorios.contasReceber');
    Route::post('/relatorios/contas-receber/pagar/{parcela}', [App\Http\Controllers\RelatorioController::class, 'pagarParcela'])->name('relatorios.pagarParcela');

    Route::get('/relatorios/comissao', [RelatorioController::class, 'comissao'])->name('relatorios.comissao');
    Route::get('/relatorios/comissao/pdf', [RelatorioController::class, 'comissaoPdf'])->name('relatorios.comissao.pdf');

    Route::get('/empresa/editar', [EmpresaController::class, 'edit'])->name('empresa.edit');
    Route::post('/empresa/editar', [EmpresaController::class, 'update'])->name('empresa.update');

    Route::get('/clientes-json', [App\Http\Controllers\ClienteController::class, 'allJson'])->name('clientes.allJson');

    // Rotas de Devoluções
    Route::get('/devolucoes/search-vendas', [DevolucaoController::class, 'searchVendasByNFe'])->name('devolucoes.searchVendas');
    Route::get('/devolucoes/venda/{vendaId}/itens', [DevolucaoController::class, 'getVendaItens'])->name('devolucoes.getVendaItens');
    Route::resource('devolucoes', DevolucaoController::class);
    Route::post('/devolucoes/{devolucao}/aprovar', [DevolucaoController::class, 'aprovar'])->name('devolucoes.aprovar');
    Route::post('/devolucoes/{devolucao}/rejeitar', [DevolucaoController::class, 'rejeitar'])->name('devolucoes.rejeitar');
    
    // Rota de teste temporária
    Route::get('/teste-devolucoes', function() {
        return response()->json(['message' => 'Rota de teste funcionando']);
    })->name('teste.devolucoes');
    
    // Rota de teste para verificar autenticação
    Route::get('/teste-auth', function() {
        return response()->json([
            'authenticated' => auth()->check(),
            'user_id' => auth()->id(),
            'credencial_id' => auth()->user()->credencial_id ?? null
        ]);
    })->name('teste.auth');
    
    // Rota de teste específica para devoluções
    Route::get('/teste-devolucoes-simple', function() {
        \Log::info('Rota de teste devoluções simples chamada');
        return response()->json(['message' => 'Rota de devoluções funcionando']);
    })->name('teste.devolucoes.simple');
    
    Route::post('/credencial/backup', [App\Http\Controllers\CredencialController::class, 'backup'])->name('credencial.backup');
    Route::post('/credencial/restore', [App\Http\Controllers\CredencialController::class, 'restore'])->name('credencial.restore');
    Route::get('/download-backup/{filename}', function ($filename) {
        $path = storage_path('app/private/' . $filename);
        if (!file_exists($path)) {
            abort(404);
        }
        return response()->download($path);
    })->name('credencial.downloadBackup');

    Route::post('/vendas/{venda}/emitir-nfe', [App\Http\Controllers\NFeController::class, 'emitir'])->name('vendas.emitirNfe');

    Route::get('/nfe/download-xml/{filename}', function ($filename) {
        $path = storage_path('app/nfe/' . $filename);
        if (!file_exists($path)) {
            abort(404);
        }
        return response()->download($path);
    })->name('nfe.downloadXml');

    Route::get('/certificado/upload', [CertificadoController::class, 'showUploadForm'])->name('certificado.upload.form');
    Route::post('/certificado/upload', [CertificadoController::class, 'upload'])->name('certificado.upload');

    // Rotas para download e envio de NFe
    Route::get('/vendas/{venda}/nfe-pdf', [App\Http\Controllers\NFeController::class, 'baixarNfePdf'])->name('vendas.baixarNfePdf');
    Route::get('/vendas/{venda}/nfe-xml', [App\Http\Controllers\NFeController::class, 'baixarNfeXml'])->name('vendas.baixarNfeXml');
    Route::post('/vendas/{venda}/enviar-nfe-email', [App\Http\Controllers\NFeController::class, 'enviarNfePorEmail'])->name('vendas.enviarNfePorEmail');
    Route::get('/vendas/{venda}/danfe-oficial', [App\Http\Controllers\NFeController::class, 'baixarDanfeOficial'])->name('vendas.danfeOficial');
    Route::get('/nfe/danfe/{vendaId}', [App\Http\Controllers\NFeController::class, 'baixarDanfeOficial'])->name('nfe.danfe');
    Route::get('/nfe/pdf/{vendaId}', [App\Http\Controllers\NFeController::class, 'baixarNfePdfDireto'])->name('nfe.pdf');
    Route::get('/nfe/xml/{vendaId}', [App\Http\Controllers\NFeController::class, 'baixarNfeXmlDireto'])->name('nfe.xml');
    
    // Rotas para download local de NFe (arquivos gerados localmente)
    Route::get('/nfe/local/pdf/{ordemId}', [App\Http\Controllers\NFeController::class, 'baixarNfePdfLocal'])->name('nfe.local.pdf');
    Route::get('/nfe/local/xml/{ordemId}', [App\Http\Controllers\NFeController::class, 'baixarNfeXmlLocal'])->name('nfe.local.xml');
    
    // Rota para download de documento de serviço
    Route::get('/documentos/servico/{ordemId}/pdf', [App\Http\Controllers\OrdemServicoController::class, 'baixarDocumentoServico'])->name('documentos.servico.pdf');
});

Route::post('/stripe/webhook', function(Request $request) {
    \Stripe\Stripe::setApiKey(env('STRIPE_KEY'));
    $endpoint_secret = env('STRIPE_WEBHOOK_SECRET');
    $payload = $request->getContent();
    $sig_header = $request->header('stripe-signature');
    try {
        $event = \Stripe\Webhook::constructEvent($payload, $sig_header, $endpoint_secret);
    } catch (\Exception $e) {
        Log::error('Stripe webhook error: ' . $e->getMessage());
        return response('Webhook Error', 400);
    }
    if ($event->type === 'checkout.session.completed') {
        $session = $event->data->object;
        $credencialId = $session->metadata->credencial_id ?? null;
        $plano = $session->metadata->plano ?? null;
        if ($credencialId && $plano) {
            $dias = match($plano) {
                'mensal' => 30,
                'semestral' => 180,
                'anual' => 365,
                'teste' => 1,
                default => 30,
            };
            $credencial = \App\Models\Credencial::find($credencialId);
            if ($credencial) {
                $credencial->update([
                    'ativo' => true,
                    'plano' => $plano,
                    'data_expiracao' => now()->addDays($dias),
                ]);
            }
        }
    }
    return response('Webhook handled', 200);
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/teste-openssl', function () {
    return 'OpenSSL: ' . (extension_loaded('openssl') ? 'HABILITADO' : 'NÃO HABILITADO') . '<br>' .
           'Função openssl_pkcs12_read: ' . (function_exists('openssl_pkcs12_read') ? 'DISPONÍVEL' : 'NÃO DISPONÍVEL');
});

Route::get('/rota-teste', function () {
    return 'rota funcionando';
});
