<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Credencial;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Services\MercadoPagoService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CredencialController extends Controller
{
    public function create()
    {
        return view('credenciais.create');
    }

    public function store(Request $request)
    {
        Log::info('Iniciando cadastro de credencial', ['request_data' => $request->except(['password', 'password_confirmation'])]);
        
        $request->validate([
            // Campos obrigatórios
            'razao_social' => 'required|string|unique:credenciais,nome',
            'nome_fantasia' => 'required|string',
            'nome_responsavel' => 'required|string',
            'nome_usuario' => 'required|string|unique:users,usuario',
            'password' => 'required|string|min:6|confirmed',
            'credencial' => 'required|string|alpha_dash|unique:credenciais,credencial',
            
            // Campos opcionais
            'cnpj' => 'nullable|string|unique:credenciais,cnpj',
            'cpf' => 'nullable|string|unique:credenciais,cpf',
            'telefone' => 'nullable|string',
            'email' => 'nullable|email',
            'responsavel_legal' => 'nullable|string',
            'cpf_responsavel' => 'nullable|string',
            'logradouro' => 'nullable|string',
            'numero' => 'nullable|string',
            'uf' => 'nullable|string|max:2',
            'cep' => 'nullable|string',
            'pais' => 'nullable|string',
            'inscricao_estadual' => 'nullable|string',
            'inscricao_municipal' => 'nullable|string',
            'regime_tributario' => 'nullable|string',
            'cnae' => 'nullable|string',
            'data_inicio_atividade' => 'nullable|date',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'certificado_digital' => 'nullable|file|mimes:pfx,p12|max:4096',
            'senha_certificado' => 'nullable|string',
            'complemento' => 'nullable|string',
            'bairro' => 'nullable|string',
            'municipio' => 'nullable|string',
            'codigo_ibge' => 'nullable|string',
        ], [
            'razao_social.required' => 'A Razão Social é obrigatória.',
            'razao_social.unique' => 'Já existe uma credencial com esse nome. Por favor, escolha outro nome.',
            'nome_fantasia.required' => 'O Nome Fantasia é obrigatório.',
            'nome_responsavel.required' => 'O Nome do Responsável é obrigatório.',
            'nome_usuario.required' => 'O Nome de Usuário é obrigatório.',
            'nome_usuario.unique' => 'Este nome de usuário já está em uso.',
            'password.required' => 'A Senha é obrigatória.',
            'password.min' => 'A senha deve ter pelo menos 6 caracteres.',
            'password.confirmed' => 'A confirmação da senha não confere.',
            'credencial.required' => 'A Credencial de acesso é obrigatória.',
            'credencial.unique' => 'Esta credencial já está em uso.',
            'cnpj.unique' => 'Este CNPJ já está cadastrado.',
            'cpf.unique' => 'Este CPF já está cadastrado.',
        ]);

        DB::beginTransaction();
        try {
            // Upload dos arquivos
            $logoPath = null;
            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('logos', 'public');
            }
            $certificadoPath = null;
            if ($request->hasFile('certificado_digital')) {
                $certificadoPath = $request->file('certificado_digital')->store('certificados', 'private');
            }
            $credencial = Credencial::create([
                'credencial' => $request->credencial,
                'nome' => $request->razao_social, // nome do sistema = razão social
                'razao_social' => $request->razao_social,
                'nome_fantasia' => $request->nome_fantasia,
                'cnpj' => $request->filled('cnpj') ? preg_replace('/\D/', '', $request->input('cnpj')) : null,
                'cpf' => $request->filled('cpf') ? preg_replace('/\D/', '', $request->input('cpf')) : null,
                'inscricao_estadual' => $request->inscricao_estadual,
                'inscricao_municipal' => $request->inscricao_municipal,
                'regime_tributario' => $request->regime_tributario,
                'cnae' => $request->cnae,
                'data_inicio_atividade' => $request->data_inicio_atividade,
                'telefone' => $request->telefone,
                'email' => $request->email,
                'responsavel_legal' => $request->responsavel_legal,
                'cpf_responsavel' => $request->filled('cpf_responsavel') ? preg_replace('/\D/', '', $request->cpf_responsavel) : null,
                'logradouro' => $request->logradouro,
                'numero' => $request->numero,
                'complemento' => $request->complemento,
                'bairro' => $request->bairro,
                'municipio' => $request->municipio,
                'codigo_ibge' => $request->codigo_ibge,
                'uf' => $request->uf,
                'cep' => $request->cep,
                'pais' => $request->pais,
                'logo' => $logoPath,
                'certificado_digital' => $certificadoPath,
                'senha_certificado' => $request->senha_certificado,
                'ativo' => true, // Ativa imediatamente para teste grátis
                'plano' => 'gratis', // Plano gratuito de 7 dias
                'data_expiracao' => now()->addDays(7), // 7 dias grátis
                'isenta' => false, // Não é isenta, apenas período gratuito
            ]);

            $user = User::create([
                'credencial_id' => $credencial->id,
                'usuario' => $request->nome_usuario,
                'nome' => $request->nome_responsavel,
                'password' => Hash::make($request->password),
                'ativo' => true,
                'is_admin' => true, // Sempre cria como administrador
            ]);

            // Atribuir todos os módulos ao usuário
            $user->modules()->sync(\App\Models\Module::pluck('id')->toArray());

            DB::commit();
            Log::info('Credencial criada com sucesso - 7 dias grátis', ['credencial_id' => $credencial->id, 'user_id' => $user->id]);
            // Redireciona para página de boas-vindas com 7 dias grátis
            return redirect()->route('credenciais.boas-vindas', $credencial->id);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erro ao cadastrar credencial', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
            return back()->withErrors(['erro' => 'Erro ao cadastrar empresa: ' . $e->getMessage()])->withInput();
        }
    }

    public function boasVindas($id)
    {
        $credencial = Credencial::findOrFail($id);
        $diasRestantes = round(now()->diffInDays($credencial->data_expiracao, false));
        return view('credenciais.boas-vindas', compact('credencial', 'diasRestantes'));
    }

    public function planos($id)
    {
        $credencial = Credencial::findOrFail($id);
        return view('credenciais.planos', compact('credencial'));
    }

    public function escolherPlano(Request $request, $id)
    {
        $credencial = Credencial::findOrFail($id);
        // Loja1 e Futuro são isentas pelo campo 'credencial'
        if (in_array($credencial->credencial, ['Loja1', 'Futuro'])) {
            $credencial->update([
                'plano' => 'isento',
                'data_expiracao' => null,
                'ativo' => true,
                'isenta' => true,
            ]);
            return redirect('/')->with('success', 'Cadastro realizado com sucesso!');
        }
        
        $request->validate([
            'plano' => 'required|in:mensal,semestral,anual,teste',
        ]);
        
        $dias = match($request->plano) {
            'mensal' => 30,
            'semestral' => 180,
            'anual' => 365,
            'teste' => 1, // 1 dia para teste
        };
        
        $credencial->update([
            'plano' => $request->plano,
            'data_expiracao' => now()->addDays($dias),
            'ativo' => false, // Só ativa após pagamento
            'isenta' => false,
        ]);
        
        // Redireciona para o checkout do Mercado Pago
        return redirect()->route('credenciais.checkoutMercadoPago', $credencial->id)->with('plano', $request->plano);
    }

    public function renovar($id)
    {
        Log::info('=== MÉTODO RENOVAR CHAMADO ===', [
            'credencial_id' => $id,
            'request_method' => request()->method(),
            'request_url' => request()->url(),
            'user_agent' => request()->userAgent()
        ]);
        $credencial = Credencial::findOrFail($id);
        $data_inicio = $credencial->data_expiracao && now()->lt($credencial->data_expiracao)
            ? $credencial->data_expiracao
            : now();
        Log::info('Dados da renovação', [
            'credencial_id' => $credencial->id,
            'credencial_nome' => $credencial->nome,
            'credencial_credencial' => $credencial->credencial,
            'data_inicio' => $data_inicio,
            'data_expiracao_atual' => $credencial->data_expiracao,
            'ativo' => $credencial->ativo,
            'isenta' => $credencial->isenta,
            'plano' => $credencial->plano
        ]);
        return view('credenciais.renovar', compact('credencial', 'data_inicio'));
    }

    public function checkoutMercadoPago(Request $request, $id)
    {
        Log::info('=== CHECKOUT MERCADO PAGO INICIADO ===', [
            'credencial_id' => $id,
            'request_method' => $request->method(),
            'request_url' => $request->url(),
            'request_all' => $request->all(),
            'user_agent' => $request->userAgent()
        ]);

        $credencial = Credencial::findOrFail($id);
        
        Log::info('Checkout Stripe iniciado', [
            'credencial_id' => $credencial->id,
            'credencial_nome' => $credencial->nome,
            'credencial_credencial' => $credencial->credencial,
            'credencial_isenta' => $credencial->isenta,
            'plano' => $request->plano
        ]);

        // Verificar se é credencial isenta
        $isCredencialIsenta = in_array($credencial->credencial, ['Loja1', 'Futuro']);
        
        Log::info('Verificação de credencial isenta', [
            'credencial_credencial' => $credencial->credencial,
            'isCredencialIsenta' => $isCredencialIsenta,
            'credencial_isenta_field' => $credencial->isenta,
            'plano' => $request->plano,
            'request_all' => $request->all(),
            'session_plano' => session('plano')
        ]);

        // Se for credencial isenta e plano gratuito, permitir
        if ($isCredencialIsenta && $request->plano === 'gratis') {
            Log::info('Credencial isenta com plano gratuito - permitindo acesso');
            return redirect()->route('dashboard');
        }

        // Se for credencial isenta mas plano pago, continuar
        if ($isCredencialIsenta && $request->plano !== 'gratis') {
            Log::info('Plano de teste selecionado - continuando processamento');
        }

        // Se não for isenta, verificar se tem plano gratuito
        if (!$isCredencialIsenta && $request->plano === 'gratis') {
            Log::info('Credencial não isenta com plano gratuito - bloqueando');
            return back()->with('error', 'Credenciais não isentas não podem usar planos gratuitos.');
        }

        Log::info('Passou pela verificação de credencial isenta - continuando processamento');

        // Verificar configuração do Mercado Pago
        $accessToken = config('mercadopago.access_token');
        Log::info('Verificando configuração do Mercado Pago', [
            'mp_access_token_exists' => !empty($accessToken),
            'mp_access_token_length' => strlen($accessToken),
            'plano' => $request->plano,
            'app_env' => config('app.env')
        ]);

        if (empty($accessToken)) {
            Log::error('Access Token do Mercado Pago não configurado');
            return back()->with('error', 'Configuração de pagamento não encontrada.');
        }

        try {
            // Definir preços dos planos
            $precos = [
                'mensal' => 29.90,
                'semestral' => 149.90,
                'anual' => 299.90,
                'teste' => 0.50
            ];

            $preco = $precos[$request->plano] ?? 29.90;
            
            Log::info('Criando preferência do Mercado Pago', [
                'plano' => $request->plano,
                'preco' => $preco,
                'credencial_nome' => $credencial->nome
            ]);

            // Definir preços dos planos
            $precos = [
                'mensal' => 2990,      // R$ 29,90 em centavos
                'semestral' => 14990,  // R$ 149,90 em centavos
                'anual' => 29990,      // R$ 299,90 em centavos
                'teste' => 50          // R$ 0,50 em centavos
            ];

            $mpService = new MercadoPagoService();
            $preference = $mpService->createPreference($request->plano, $credencial, $precos);

            if ($preference && isset($preference->init_point)) {
                // Armazenar informações do pagamento na sessão
                session([
                    'pagamento_credencial_id' => $credencial->id,
                    'pagamento_plano' => $request->plano,
                    'pagamento_preference_id' => $preference->id,
                    'pagamento_timestamp' => now()->timestamp
                ]);

                Log::info('Preferência criada com sucesso', [
                    'preference_id' => $preference->id,
                    'init_point' => $preference->init_point
                ]);

                // Redirecionar para o Mercado Pago
                return redirect($preference->init_point);
            } else {
                Log::error('Erro ao criar preferência do Mercado Pago', [
                    'preference' => $preference
                ]);
                return back()->with('error', 'Erro ao processar pagamento.');
            }

        } catch (\Exception $e) {
            Log::error('Erro no checkout do Mercado Pago', [
                'credencial_id' => $credencial->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Erro ao processar pagamento: ' . $e->getMessage());
        }
    }

    public function checkoutSuccess($id, Request $request)
    {
        // Exibe mensagem de sucesso, a ativação real será feita via webhook
        return view('credenciais.sucesso', ['credencial' => Credencial::findOrFail($id)]);
    }

    public function sucesso($id)
    {
        $credencial = Credencial::findOrFail($id);
        
        Log::info('=== PÁGINA DE SUCESSO CARREGADA ===', [
            'credencial_id' => $id,
            'credencial_nome' => $credencial->nome,
            'status_atual' => $credencial->ativo ? 'Ativo' : 'Inativo'
        ]);
        
        // Verificação automática direta
        $pagamentoAprovado = $this->verificarPagamentoAprovado($id);
        
        if ($pagamentoAprovado) {
            Log::info('🎉 PAGAMENTO APROVADO - ATIVANDO CREDENCIAL!', [
                'credencial_id' => $id,
                'payment_id' => $pagamentoAprovado['id'],
                'amount' => $pagamentoAprovado['transaction_amount']
            ]);
            
            // Ativar credencial
            $amount = $pagamentoAprovado['transaction_amount'];
            $this->ativarCredencialPorValor($credencial, $amount);
            
            // Redirecionar para dashboard
            return redirect()->route('dashboard')
                ->with('success', 'Pagamento confirmado! Sua credencial foi ativada.');
        }
        
        // Se não encontrou pagamento aprovado, mostrar página de verificação
        return view('credenciais.sucesso', compact('credencial'));
    }

    private function verificarPagamentoAprovado($credencialId)
    {
        try {
            $url = "https://api.mercadopago.com/v1/payments/search";
            $params = [
                'external_reference' => $credencialId,
                'sort' => 'date_created',
                'criteria' => 'desc'
            ];
            
            $queryString = http_build_query($params);
            $fullUrl = $url . '?' . $queryString;
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $fullUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . config('mercadopago.access_token'),
                'Content-Type: application/json'
            ]);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode === 200) {
                $data = json_decode($response, true);
                $pagamentos = $data['results'] ?? [];
                
                Log::info('Verificação de pagamento', [
                    'credencial_id' => $credencialId,
                    'pagamentos_encontrados' => count($pagamentos)
                ]);
                
                foreach ($pagamentos as $pagamento) {
                    Log::info('Verificando pagamento', [
                        'payment_id' => $pagamento['id'],
                        'status' => $pagamento['status'],
                        'amount' => $pagamento['transaction_amount'],
                        'external_reference' => $pagamento['external_reference']
                    ]);
                    
                    if ($pagamento['status'] === 'approved') {
                        return $pagamento;
                    }
                }
            }
            
        } catch (\Exception $e) {
            Log::error('Erro ao verificar pagamento', [
                'credencial_id' => $credencialId,
                'error' => $e->getMessage()
            ]);
        }
        
        return null;
    }

    public function checkStatus($id)
    {
        $credencial = Credencial::findOrFail($id);
        
        return response()->json([
            'ativo' => $credencial->ativo,
            'data_expiracao' => $credencial->data_expiracao,
            'plano' => $credencial->plano,
            'isenta' => $credencial->isenta,
            'status_text' => $credencial->ativo ? 'Ativo' : 'Pendente de Ativação'
        ]);
    }

    public function edit()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        $credencial = $user->credencial;

        if (!$credencial) {
            return redirect()->route('dashboard')->with('error', 'Credencial não encontrada.');
        }

        return view('empresa.edit', compact('credencial'));
    }

    public function update(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        $credencial = $user->credencial;

        if (!$credencial) {
            return redirect()->route('dashboard')->with('error', 'Credencial não encontrada.');
        }

        $request->validate([
            'razao_social' => 'required|string|unique:credenciais,nome,' . $credencial->id,
            'nome_fantasia' => 'nullable|string',
            'cnpj' => 'nullable|string|size:18|unique:credenciais,cnpj,' . $credencial->id,
            'cpf' => 'nullable|string|min:11|max:14|unique:credenciais,cpf,' . $credencial->id,
            'telefone' => 'nullable|string',
            'email' => 'required|email',
            'responsavel_legal' => 'nullable|string',
            'cpf_responsavel' => 'nullable|string',
            'logradouro' => 'nullable|string',
            'numero' => 'nullable|string',
            'uf' => 'nullable|string|max:2',
            'cep' => 'nullable|string',
            'pais' => 'nullable|string',
            'inscricao_estadual' => 'nullable|string',
            'inscricao_municipal' => 'nullable|string',
            'regime_tributario' => 'nullable|string',
            'cnae' => 'nullable|string',
            'data_inicio_atividade' => 'nullable|date',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'certificado_digital' => 'nullable|file|mimes:pfx,p12|max:4096',
            'senha_certificado' => 'nullable|string',
            'complemento' => 'nullable|string',
            'bairro' => 'nullable|string',
            'municipio' => 'nullable|string',
            'codigo_ibge' => 'nullable|string',
        ]);

        $data = $request->all();
        // Normaliza CNPJ e CPF
        if ($request->filled('cnpj')) {
            $data['cnpj'] = preg_replace('/\D/', '', $request->input('cnpj'));
        }
        if ($request->filled('cpf')) {
            $data['cpf'] = preg_replace('/\D/', '', $request->input('cpf'));
        }
        $data['codigo_ibge'] = $request->input('codigo_ibge');

        if ($request->hasFile('logo')) {
            // Se já existir uma logo, deleta
            if ($credencial->logo && \Storage::disk('public')->exists($credencial->logo)) {
                \Storage::disk('public')->delete($credencial->logo);
            }
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        if ($request->hasFile('certificado_digital')) {
            // Se já existir um certificado, deleta
            if ($credencial->certificado_digital && \Storage::disk('private')->exists($credencial->certificado_digital)) {
                \Storage::disk('private')->delete($credencial->certificado_digital);
            }
            $data['certificado_digital'] = $request->file('certificado_digital')->store('certificados', 'private');
            // Apenas atualiza a senha se um novo certificado for enviado E uma nova senha for fornecida
            if ($request->filled('senha_certificado')) {
                $data['senha_certificado'] = $request->senha_certificado;
            }
        } elseif ($request->filled('senha_certificado')) {
             // Atualiza a senha mesmo sem trocar o certificado
            $data['senha_certificado'] = $request->senha_certificado;
        }

        \Log::info('Request recebido em update credencial:', $request->all());
        \Log::info('Dados enviados para update credencial:', $data);

        try {
            // Atualiza o nome da credencial (usado internamente no sistema)
            $data['nome'] = $data['razao_social'];
            $credencial->update($data);
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => true, 'message' => 'Dados da empresa atualizados com sucesso!']);
            }
            return redirect()->route('empresa.edit')->with('success', 'Dados da empresa atualizados com sucesso!')->with('certificado_feedback', ['success' => true, 'message' => 'Certificado digital salvo e validado com sucesso!']);
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Erro ao atualizar dados: ' . $e->getMessage()], 400);
            }
            return back()->with('error', 'Erro ao atualizar dados: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Gera um backup dos dados da credencial do usuário autenticado.
     */
    public function backup(Request $request)
    {
        $user = auth()->user();
        $credencial = $user->credencial;
        if (!$credencial) {
            return response()->json(['success' => false, 'message' => 'Credencial não encontrada.'], 404);
        }

        // Coletar dados relacionados à credencial
        $clientes = $credencial->hasMany(\App\Models\Cliente::class)->get();
        $produtos = $credencial->hasMany(\App\Models\Produto::class)->get();
        $ordens = $credencial->hasMany(\App\Models\OrdemServico::class)->get();
        $vendas = $credencial->hasMany(\App\Models\Venda::class)->get();
        $fornecedores = $credencial->hasMany(\App\Models\Fornecedor::class)->get();

        $backupData = [
            'credencial' => $credencial,
            'clientes' => $clientes,
            'produtos' => $produtos,
            'ordens' => $ordens,
            'vendas' => $vendas,
            'fornecedores' => $fornecedores,
            'backup_date' => now()->toDateTimeString(),
        ];

        $filename = 'backup_' . $credencial->id . '_' . now()->format('Ymd_His') . '.json';
        $path = storage_path('app/private/' . $filename);
        file_put_contents($path, json_encode($backupData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return response()->json([
            'success' => true,
            'message' => 'Backup gerado com sucesso!',
            'file' => $filename,
            'download_url' => url('/download-backup/' . $filename)
        ]);
    }

    public function restore(Request $request)
    {
        $user = auth()->user();
        $credencial = $user->credencial;
        if (!$credencial) {
            return response()->json(['success' => false, 'message' => 'Credencial não encontrada.'], 404);
        }

        $request->validate([
            'backup_file' => 'required|file|mimes:json,txt',
        ]);

        $json = file_get_contents($request->file('backup_file')->getRealPath());
        $data = json_decode($json, true);
        if (!$data) {
            return response()->json(['success' => false, 'message' => 'Arquivo de backup inválido.'], 400);
        }

        // Limpa dados antigos
        \App\Models\Venda::where('credencial_id', $credencial->id)->delete();
        \App\Models\OrdemServico::where('credencial_id', $credencial->id)->delete();
        \App\Models\Produto::where('credencial_id', $credencial->id)->delete();
        \App\Models\Cliente::where('credencial_id', $credencial->id)->delete();
        \App\Models\Fornecedor::where('credencial_id', $credencial->id)->delete();

        // Mapas para IDs antigos -> novos
        $fornecedorMap = [];
        $clienteMap = [];

        // 1. Restaurar fornecedores
        if (!empty($data['fornecedores'])) {
            foreach ($data['fornecedores'] as $fornecedor) {
                $oldId = $fornecedor['id'];
                unset($fornecedor['id']);
                $fornecedor['credencial_id'] = $credencial->id;
                $novo = \App\Models\Fornecedor::create($fornecedor);
                $fornecedorMap[$oldId] = $novo->id;
            }
        }

        // 2. Restaurar clientes
        if (!empty($data['clientes'])) {
            foreach ($data['clientes'] as $cliente) {
                $oldId = $cliente['id'];
                unset($cliente['id']);
                $cliente['credencial_id'] = $credencial->id;
                $novo = \App\Models\Cliente::create($cliente);
                $clienteMap[$oldId] = $novo->id;
            }
        }

        // 3. Restaurar produtos
        if (!empty($data['produtos'])) {
            foreach ($data['produtos'] as $produto) {
                unset($produto['id']);
                $produto['credencial_id'] = $credencial->id;
                // Mapear fornecedor_id
                if (!empty($produto['fornecedor_id']) && isset($fornecedorMap[$produto['fornecedor_id']])) {
                    $produto['fornecedor_id'] = $fornecedorMap[$produto['fornecedor_id']];
                } else {
                    $produto['fornecedor_id'] = null;
                }
                \App\Models\Produto::create($produto);
            }
        }

        // 4. Restaurar ordens de serviço
        if (!empty($data['ordens'])) {
            foreach ($data['ordens'] as $ordem) {
                unset($ordem['id']);
                $ordem['credencial_id'] = $credencial->id;
                // Mapear cliente_id
                if (!empty($ordem['cliente_id']) && isset($clienteMap[$ordem['cliente_id']])) {
                    $ordem['cliente_id'] = $clienteMap[$ordem['cliente_id']];
                } else {
                    $ordem['cliente_id'] = null;
                }
                \App\Models\OrdemServico::create($ordem);
            }
        }

        // 5. Restaurar vendas
        if (!empty($data['vendas'])) {
            foreach ($data['vendas'] as $venda) {
                unset($venda['id']);
                $venda['credencial_id'] = $credencial->id;
                // Mapear cliente_id
                if (!empty($venda['cliente_id']) && isset($clienteMap[$venda['cliente_id']])) {
                    $venda['cliente_id'] = $clienteMap[$venda['cliente_id']];
                } else {
                    $venda['cliente_id'] = null;
                }
                \App\Models\Venda::create($venda);
            }
        }

        return response()->json(['success' => true, 'message' => 'Backup restaurado com sucesso!']);
    }

    public function verificarPagamento(Request $request, $id)
    {
        $credencial = Credencial::findOrFail($id);
        
        try {
            Log::info('=== VERIFICAÇÃO DIRETA NA API DO MERCADO PAGO ===', [
                'credencial_id' => $id,
                'request_method' => $request->method(),
                'request_all' => $request->all()
            ]);
            
            // Buscar pagamentos diretamente na API do Mercado Pago
            $url = "https://api.mercadopago.com/v1/payments/search";
            $params = [
                'external_reference' => $id,
                'sort' => 'date_created',
                'criteria' => 'desc',
                'range' => 'date_created',
                'begin_date' => now()->subDays(1)->toISOString(), // Últimas 24 horas
                'end_date' => now()->toISOString()
            ];
            
            $queryString = http_build_query($params);
            $fullUrl = $url . '?' . $queryString;
            
            Log::info('Buscando pagamentos na API', [
                'url' => $fullUrl,
                'credencial_id' => $id
            ]);
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $fullUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . config('mercadopago.access_token'),
                'Content-Type: application/json'
            ]);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode === 200) {
                $data = json_decode($response, true);
                $pagamentos = $data['results'] ?? [];
                
                Log::info('Pagamentos encontrados na API', [
                    'count' => count($pagamentos),
                    'credencial_id' => $id
                ]);
                
                foreach ($pagamentos as $payment) {
                    if ($payment['status'] === 'approved') {
                        Log::info('🎉 PAGAMENTO APROVADO ENCONTRADO!', [
                            'payment_id' => $payment['id'],
                            'status' => $payment['status'],
                            'amount' => $payment['transaction_amount'],
                            'external_reference' => $payment['external_reference']
                        ]);
                        
                        // Ativar credencial baseado no valor
                        $amount = $payment['transaction_amount'];
                        $this->ativarCredencialPorValor($credencial, $amount);
                        
                        // Limpar dados da sessão
                        session()->forget([
                            'pagamento_credencial_id',
                            'pagamento_plano',
                            'pagamento_preference_id',
                            'pagamento_timestamp'
                        ]);

                        return response()->json([
                            'success' => true,
                            'message' => 'Pagamento confirmado! Credencial ativada.',
                            'redirect' => route('dashboard')
                        ]);
                    }
                }
                
                Log::info('Nenhum pagamento aprovado encontrado', [
                    'credencial_id' => $id,
                    'pagamentos_verificados' => count($pagamentos)
                ]);
                
                // Se não encontrou pagamento aprovado, retornar que ainda está verificando
                return response()->json([
                    'success' => false,
                    'message' => 'Pagamento ainda não confirmado. Aguarde...',
                    'retry' => true
                ]);
                
            } else {
                Log::error('Erro ao buscar pagamentos na API', [
                    'http_code' => $httpCode,
                    'response' => $response,
                    'credencial_id' => $id
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao verificar pagamento. Por favor, tente novamente.'
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Erro ao verificar pagamento', [
                'credencial_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Erro ao verificar pagamento: ' . $e->getMessage()
            ]);
        }
    }

    private function ativarCredencial($credencial, $plano)
    {
        Log::info('Ativando credencial', [
            'credencial_id' => $credencial->id,
            'plano' => $plano
        ]);

        // Calcular nova data de expiração
        $diasPlano = [
            'mensal' => 30,
            'semestral' => 180,
            'anual' => 365,
            'teste' => 1,
        ];

        $dias = $diasPlano[$plano] ?? 30;

        // Calcular data base
        $dataBase = $credencial->data_expiracao && now()->lt($credencial->data_expiracao)
            ? \Carbon\Carbon::parse($credencial->data_expiracao)
            : now();

        $novaDataExpiracao = $dataBase->copy()->addDays($dias);

        // Ativar a credencial
        $credencial->update([
            'ativo' => true,
            'data_expiracao' => $novaDataExpiracao,
            'plano' => $plano,
            'isenta' => false,
        ]);

        Log::info('Credencial ativada com sucesso', [
            'credencial_id' => $credencial->id,
            'nova_data_expiracao' => $novaDataExpiracao->format('Y-m-d H:i:s'),
            'plano' => $plano,
            'dias_adicionados' => $dias
        ]);
    }

    private function ativarCredencialPorValor($credencial, $amount)
    {
        Log::info('Ativando credencial por valor', [
            'credencial_id' => $credencial->id,
            'amount' => $amount
        ]);

        // Determinar plano baseado no valor
        $plano = 'teste';
        if ($amount == 0.50) $plano = 'teste';
        elseif ($amount == 29.90) $plano = 'mensal';
        elseif ($amount == 149.90) $plano = 'semestral';
        elseif ($amount == 299.90) $plano = 'anual';
        
        // Calcular nova data de expiração
        $diasPlano = [
            'mensal' => 30,
            'semestral' => 180,
            'anual' => 365,
            'teste' => 1,
        ];
        
        $dias = $diasPlano[$plano] ?? 1;
        $novaDataExpiracao = now()->addDays($dias);
        
        // Atualizar credencial
        $credencial->update([
            'ativo' => true,
            'data_expiracao' => $novaDataExpiracao,
            'plano' => $plano,
            'isenta' => false,
        ]);
        
        Log::info('Credencial ativada por valor', [
            'credencial_id' => $credencial->id,
            'plano' => $plano,
            'nova_data_expiracao' => $novaDataExpiracao,
            'dias_adicionados' => $dias
        ]);
    }

    public function retornoPagamento(Request $request, $id)
    {
        Log::info('=== RETORNO DO PAGAMENTO MERCADO PAGO ===', [
            'credencial_id' => $id,
            'request_all' => $request->all(),
            'query_params' => $request->query(),
            'payment_id' => $request->query('payment_id'),
            'status' => $request->query('status'),
            'preference_id' => $request->query('preference_id')
        ]);

        $credencial = Credencial::findOrFail($id);
        
        // Verificar se há payment_id na URL
        $paymentId = $request->query('payment_id');
        
        if ($paymentId) {
            try {
                // Buscar informações do pagamento diretamente na API
                $mpService = new MercadoPagoService();
                $payment = $mpService->getPayment($paymentId);
                
                if ($payment && $payment->status === 'approved') {
                    Log::info('🎉 PAGAMENTO APROVADO VIA RETORNO!', [
                        'payment_id' => $paymentId,
                        'status' => $payment->status,
                        'amount' => $payment->transaction_amount,
                        'external_reference' => $payment->external_reference
                    ]);
                    
                    // Ativar credencial baseado no valor
                    $amount = $payment->transaction_amount;
                    $this->ativarCredencialPorValor($credencial, $amount);
                    
                    // Limpar dados da sessão
                    session()->forget([
                        'pagamento_credencial_id',
                        'pagamento_plano',
                        'pagamento_preference_id',
                        'pagamento_timestamp'
                    ]);

                    return redirect()->route('dashboard')
                        ->with('success', 'Pagamento confirmado! Sua credencial foi ativada.');
                }
            } catch (\Exception $e) {
                Log::error('Erro ao verificar pagamento no retorno', [
                    'payment_id' => $paymentId,
                    'error' => $e->getMessage(),
                    'credencial_id' => $id
                ]);
            }
        }
        
        // Se não conseguiu verificar, mostrar página de verificação
        return view('credenciais.verificando', compact('credencial'));
    }

    public function verificarManual(Request $request, $id)
    {
        Log::info('=== VERIFICAÇÃO MANUAL DE PAGAMENTO ===', [
            'credencial_id' => $id,
            'request_method' => $request->method(),
            'user_agent' => $request->userAgent()
        ]);

        try {
            $credencial = Credencial::findOrFail($id);
            
            // Executar a mesma lógica do comando testar:pagamento
            $mpService = new MercadoPagoService();
            $pagamentos = $mpService->getPaymentsByExternalReference($id);
            
            Log::info('Pagamentos encontrados na verificação manual', [
                'credencial_id' => $id,
                'total_pagamentos' => count($pagamentos)
            ]);
            
            $pagamentoAprovado = null;
            foreach ($pagamentos as $pagamento) {
                Log::info('Verificando pagamento', [
                    'payment_id' => $pagamento['id'],
                    'status' => $pagamento['status'],
                    'amount' => $pagamento['transaction_amount'],
                    'date_created' => $pagamento['date_created']
                ]);
                
                if ($pagamento['status'] === 'approved') {
                    $pagamentoAprovado = $pagamento;
                    break;
                }
            }
            
            if ($pagamentoAprovado) {
                Log::info('🎉 PAGAMENTO APROVADO ENCONTRADO NA VERIFICAÇÃO MANUAL!', [
                    'payment_id' => $pagamentoAprovado['id'],
                    'amount' => $pagamentoAprovado['transaction_amount'],
                    'credencial_id' => $id
                ]);
                
                // Ativar credencial
                $amount = $pagamentoAprovado['transaction_amount'];
                $this->ativarCredencialPorValor($credencial, $amount);
                
                // Limpar dados da sessão
                session()->forget([
                    'pagamento_credencial_id',
                    'pagamento_plano',
                    'pagamento_preference_id',
                    'pagamento_timestamp'
                ]);
                
                return response()->json([
                    'success' => true,
                    'message' => 'Pagamento confirmado! Sua credencial foi ativada.',
                    'redirect' => route('dashboard')
                ]);
            } else {
                Log::info('Nenhum pagamento aprovado encontrado na verificação manual', [
                    'credencial_id' => $id,
                    'pagamentos_verificados' => count($pagamentos)
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Nenhum pagamento aprovado encontrado. Tente novamente em alguns segundos.',
                    'retry' => true
                ]);
            }
            
        } catch (\Exception $e) {
            Log::error('Erro na verificação manual de pagamento', [
                'credencial_id' => $id,
                'error' => $e->getMessage()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Erro ao verificar pagamento: ' . $e->getMessage()
            ]);
        }
    }
} 