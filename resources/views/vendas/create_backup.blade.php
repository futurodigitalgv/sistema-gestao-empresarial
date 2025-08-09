@extends('layouts.painel')

@section('content')
    <div class="p-4">
    <h2 class="mb-4">Painel de Vendas</h2>

        <!-- Tipo de Operação -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            Tipo de Operação
        </div>
        <div class="card-body">
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="tipo_operacao" id="radioVenda" value="venda" checked>
                <label class="form-check-label" for="radioVenda">Venda</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="tipo_operacao" id="radioOrcamento" value="orcamento">
                <label class="form-check-label" for="radioOrcamento">Orçamento</label>
            </div>
        </div>
    </div>

        <!-- Dados do Cliente -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            Dados do Cliente
        </div>
        <div class="card-body">
            <div class="form-group mb-3">
                <label for="searchCliente" class="form-label">Buscar Cliente</label>
                <div class="input-group">
                    <input type="text" class="form-control" id="searchCliente" placeholder="Digite o nome do cliente...">
                    <button class="btn btn-outline-secondary" type="button" id="btnCadastrarCliente">
                        <i class="fas fa-user-plus"></i> Cadastrar
                    </button>
                </div>
                <div id="clientSearchResults" class="list-group mt-2"></div>
                <input type="hidden" id="clienteId">
                <span id="clienteSelecionado" class="mt-2 d-block"></span>
            </div>
        </div>
    </div>

        <!-- Buscar Produto -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            Buscar Produto
        </div>
        <div class="card-body">
            <div class="form-group mb-3">
                <input type="text" class="form-control" id="searchProduto" placeholder="Digite o nome ou código do produto...">
                <div id="searchResults" class="list-group mt-2"></div>
            </div>
        </div>
    </div>

        <!-- Itens da Venda/Orçamento -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            Itens da Venda/Orçamento
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Qtd</th>
                            <th>Preço Unit.</th>
                            <th>Subtotal</th>
                            <th>Ações</th>
                        </tr>
                    </thead>
                    <tbody id="carrinhoItems">
                        <!-- Itens adicionados dinamicamente aqui -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

        <!-- Desconto e Pagamento -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            Desconto e Pagamento
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="descontoValor" class="form-label">Desconto (R$)</label>
                    <input type="number" step="0.01" class="form-control" id="descontoValor" value="0">
                </div>
                <div class="col-md-6">
                    <label for="descontoPercentual" class="form-label">Desconto (%)</label>
                    <input type="number" step="0.01" class="form-control" id="descontoPercentual" value="0">
                </div>
            </div>

            <div class="form-group mb-3">
                <label for="tipoPagamento" class="form-label">Tipo de Pagamento</label>
                <select class="form-control" id="tipoPagamento">
                    <option value="dinheiro">Dinheiro</option>
                    <option value="pix">PIX</option>
                    <option value="cartao_credito">Cartão de Crédito</option>
                    <option value="boleto">Boleto</option>
                </select>
            </div>

                <div id="parcelasCartaoOptions" style="display: none;">
                    <div class="mb-3">
                        <label for="parcelasCartao" class="form-label">Parcelas (Cartão)</label>
                        <input type="number" class="form-control" id="parcelasCartao" min="1" max="12" value="1">
                    </div>
                </div>

            <div id="boletoOptions" style="display: none;">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="parcelasBoleto" class="form-label">Parcelas (Boleto)</label>
                        <input type="number" class="form-control" id="parcelasBoleto" min="1" max="12" value="1">
                    </div>
                    <div class="col-md-4">
                        <label for="jurosPercentualBoleto" class="form-label">Juros (%)</label>
                        <input type="number" step="0.01" class="form-control" id="jurosPercentualBoleto" value="0">
                    </div>
                    <div class="col-md-4">
                        <label for="melhorDiaVencimento" class="form-label">Melhor dia de vencimento</label>
                        <input type="number" class="form-control" id="melhorDiaVencimento" min="1" max="28" value="10">
                    </div>
                </div>
                <div class="mt-2">
                    <p>Valor Inicial: <span id="valorInicialBoleto">R$ 0,00</span></p>
                    <p>Valor das Parcelas: <span id="valorParcelasBoleto">R$ 0,00</span></p>
                    <p>Valor Total com Juros: <span id="valorTotalComJurosBoleto">R$ 0,00</span></p>
                </div>
            </div>
        </div>
    </div>

        <!-- Total da Venda/Orçamento -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-success text-white">
            Total da Venda/Orçamento
        </div>
        <div class="card-body">
            <h3 class="text-end">Total: <span id="valorTotal">R$ 0,00</span></h3>
        </div>
    </div>

    <div class="d-grid gap-2">
        <button class="btn btn-success btn-lg" id="btnFinalizarOperacao">Finalizar Venda</button>
        <button class="btn btn-info btn-lg mt-2" id="btnEnviarEmail" style="display: none;"><i class="fas fa-envelope"></i> Enviar por E-mail</button>
        <button class="btn btn-success btn-lg mt-2" id="btnEnviarWhatsapp" style="display: none;"><i class="fab fa-whatsapp"></i> Enviar por WhatsApp</button>
        <button class="btn btn-info btn-lg mt-2" id="btnEnviarNfeEmail" style="display: none;"><i class="fas fa-envelope"></i> Enviar NFe por E-mail</button>
        <a href="#" id="btnBaixarDanfeOficial" class="btn btn-primary btn-lg mt-2" style="display: none;" target="_blank"><i class="fas fa-file-pdf"></i> Baixar DANFE Oficial</a>
    </div>

    <!-- Modal de Cadastro de Cliente -->
    <div class="modal fade" id="clienteModal" tabindex="-1" aria-labelledby="clienteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="clienteModalLabel">Cadastrar Novo Cliente</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="formCliente">
                        <div class="mb-3">
                            <label for="clienteNome" class="form-label">Nome <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="clienteNome" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="clienteCpfCnpj" class="form-label">CPF/CNPJ</label>
                                <input type="text" class="form-control" id="clienteCpfCnpj">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="clienteEmail" class="form-label">Email</label>
                                <input type="email" class="form-control" id="clienteEmail">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="clienteTelefone" class="form-label">Telefone</label>
                            <input type="text" class="form-control" id="clienteTelefone">
                        </div>
                        <div class="mb-3">
                            <label for="clienteEndereco" class="form-label">Endereço</label>
                            <input type="text" class="form-control" id="clienteEndereco">
                        </div>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="clienteNumero" class="form-label">Número</label>
                                <input type="text" class="form-control" id="clienteNumero">
                            </div>
                            <div class="col-md-8 mb-3">
                                <label for="clienteComplemento" class="form-label">Complemento</label>
                                <input type="text" class="form-control" id="clienteComplemento">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="clienteBairro" class="form-label">Bairro</label>
                                <input type="text" class="form-control" id="clienteBairro">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="clienteCidade" class="form-label">Cidade</label>
                                <input type="text" class="form-control" id="clienteCidade">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="clienteEstado" class="form-label">Estado</label>
                                <input type="text" class="form-control" id="clienteEstado">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="clienteCep" class="form-label">CEP</label>
                                <input type="text" class="form-control" id="clienteCep">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="clienteObservacoes" class="form-label">Observações</label>
                            <textarea class="form-control" id="clienteObservacoes" rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Salvar Cliente</button>
                    </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmação de emissão de NFe -->
    <div class="modal fade" id="modalEmitirNfe" tabindex="-1" aria-labelledby="modalEmitirNfeLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalEmitirNfeLabel">Emitir Nota Fiscal?</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Deseja emitir Nota Fiscal para esta venda?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="btnNaoEmitirNfe" data-bs-dismiss="modal">Não</button>
                    <button type="button" class="btn btn-success" id="btnSimEmitirNfe">Sim, emitir NF</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript para a Tela de Vendas -->
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log("Script de vendas/create.blade.php carregado! (Nova Versão - Com Funcionalidades de Cliente)");

            // Variáveis globais para os modais (acessíveis em todo o script)
            let clienteModal;
            let ultimoIdVendaOrcamento = null; // Para armazenar o ID da venda/orçamento recém-criado
            let selectedClientEmail = null; // Variável para armazenar o e-mail do cliente selecionado
            
            // Obter referências aos novos botões
            const btnEnviarEmail = document.getElementById('btnEnviarEmail');
            const btnEnviarWhatsapp = document.getElementById('btnEnviarWhatsapp');
            const btnEnviarNfeEmail = document.getElementById('btnEnviarNfeEmail');
            const btnBaixarDanfeOficial = document.getElementById('btnBaixarDanfeOficial');

            // Função para habilitar/desabilitar botões de envio
            function toggleSendButtons(enable) {
                if (enable) {
                    btnEnviarEmail.style.display = 'block';
                    btnEnviarWhatsapp.style.display = 'block';
                    btnEnviarNfeEmail.style.display = 'block';
                } else {
                    btnEnviarEmail.style.display = 'none';
                    btnEnviarWhatsapp.style.display = 'none';
                    btnEnviarNfeEmail.style.display = 'none';
                }
            }

            toggleSendButtons(false); // Desabilitar no carregamento inicial

            // Inicialização do Modal de Cliente
            const clienteModalElement = document.getElementById('clienteModal');
            if (clienteModalElement) {
                try {
                    clienteModal = new bootstrap.Modal(clienteModalElement);
                    console.log("Modal de Cliente inicializado com sucesso!");
                } catch (error) {
                    console.error("Erro ao inicializar o Modal de Cliente:", error);
                }

                const btnCadastrarCliente = document.getElementById('btnCadastrarCliente');
                if (btnCadastrarCliente) {
                    btnCadastrarCliente.addEventListener('click', function() {
                        console.log("Botão Cadastrar Cliente clicado! (Nova Versão - Com Funcionalidades de Cliente)");
                        const formCliente = document.getElementById('formCliente');
                        if (formCliente) {
                            formCliente.reset();
                        }
                        // Limpar o e-mail do cliente selecionado ao abrir o modal de cadastro
                        selectedClientEmail = null; 
                        clienteModal.show();
                    });
                } else {
                    console.error("Elemento btnCadastrarCliente não encontrado.");
                }
            } else {
                console.error("Elemento clienteModal não encontrado.");
            }

            // Lógica para Tipo de Operação (Venda/Orçamento)
            const radioVenda = document.getElementById('radioVenda');
            const radioOrcamento = document.getElementById('radioOrcamento');

            function toggleCamposOperacao() {
                if (radioOrcamento.checked) {
                    console.log("Modo Orçamento ativado.");
                                } else {
                    console.log("Modo Venda ativado.");
                }
            }
            radioVenda.addEventListener('change', toggleCamposOperacao);
            radioOrcamento.addEventListener('change', toggleCamposOperacao);
            toggleCamposOperacao(); // Chamar ao carregar a página

            // --- Lógica de Busca e Cadastro de Cliente ---
            const searchClienteInput = document.getElementById('searchCliente');
            const clientSearchResults = document.getElementById('clientSearchResults');
            const clienteIdInput = document.getElementById('clienteId');
            const clienteSelecionadoSpan = document.getElementById('clienteSelecionado');
            const formCliente = document.getElementById('formCliente');

            // Função para buscar clientes
            searchClienteInput.addEventListener('input', debounce(async (e) => {
                const query = e.target.value.trim();
                if (query.length < 3) {
                    clientSearchResults.innerHTML = '';
                    return;
                }

                try {
                    const response = await fetch(`/clientes/search?query=${query}`);
                    const clientes = await response.json();

                    clientSearchResults.innerHTML = '';
                    if (clientes.length > 0) {
                        clientes.forEach(cliente => {
                            const item = document.createElement('a');
                            item.href = '#';
                            item.classList.add('list-group-item', 'list-group-item-action');
                            item.textContent = `${cliente.nome} (${cliente.cpf_cnpj})`;
                            item.dataset.cliente = JSON.stringify(cliente); // Armazena todos os dados do cliente
                            item.addEventListener('click', function(e) {
                                e.preventDefault();
                                const clienteSelecionadoData = JSON.parse(this.dataset.cliente);
                                clienteIdInput.value = clienteSelecionadoData.id;
                                let clienteInfo = `Cliente Selecionado: ${clienteSelecionadoData.nome}`;
                                if (clienteSelecionadoData.cpf_cnpj) {
                                    clienteInfo += ` (${clienteSelecionadoData.cpf_cnpj})`;
                                }
                                clienteSelecionadoSpan.textContent = clienteInfo;
                                // Armazena o e-mail do cliente selecionado
                                selectedClientEmail = clienteSelecionadoData.email || null;
                                clientSearchResults.innerHTML = ''; // Limpa os resultados após a seleção
                                searchClienteInput.value = ''; // Limpa o campo de busca
                            });
                            clientSearchResults.appendChild(item);
                        });
                    } else {
                        clientSearchResults.innerHTML = '<div class="list-group-item">Nenhum cliente encontrado.</div>';
                    }
                } catch (error) {
                    console.error('Erro ao buscar clientes:', error);
                    clientSearchResults.innerHTML = '<div class="list-group-item text-danger">Erro ao buscar clientes.</div>';
                }
            }, 300));

            // Função para salvar novo cliente do modal
            formCliente.addEventListener('submit', function(e) {
                e.preventDefault();
                console.log('Evento submit do formulário de cliente acionado.');

                const clienteData = {
                    nome: document.getElementById('clienteNome').value,
                    cpf_cnpj: document.getElementById('clienteCpfCnpj').value,
                    email: document.getElementById('clienteEmail').value,
                    telefone: document.getElementById('clienteTelefone').value,
                    endereco: document.getElementById('clienteEndereco').value,
                    numero: document.getElementById('clienteNumero').value,
                    complemento: document.getElementById('clienteComplemento').value,
                    bairro: document.getElementById('clienteBairro').value,
                    cidade: document.getElementById('clienteCidade').value,
                    estado: document.getElementById('clienteEstado').value,
                    cep: document.getElementById('clienteCep').value,
                    observacoes: document.getElementById('clienteObservacoes').value,
                    _token: '{{ csrf_token() }}' // Adiciona o token CSRF
                };

                console.log('Dados do cliente a serem enviados:', clienteData);
                console.log('Iniciando fetch para /clientes (POST)');

                fetch('/clientes', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(clienteData)
                })
                .then(response => {
                    console.log('Resposta do salvamento de cliente recebida.', response);
                    if (!response.ok) {
                        return response.json().then(err => { throw err; });
                    }
                    return response.json();
                })
                .then(data => {
                    if (data.success && data.cliente) {
                        console.log('Cliente salvo com sucesso no backend:', data.cliente);
                        clienteIdInput.value = data.cliente.id;
                        let clienteInfo = `Cliente Selecionado: ${data.cliente.nome}`;
                        if (data.cliente.cpf_cnpj) {
                            clienteInfo += ` (${data.cliente.cpf_cnpj})`;
                        }
                        clienteSelecionadoSpan.textContent = clienteInfo;
                        clienteModal.hide(); // Fecha o modal
                        alert('Cliente cadastrado com sucesso!');
                        toggleSendButtons(true); // Habilita os botões de envio
                    } else if (data.message) {
                        console.error('Erro retornado pelo backend ao salvar cliente:', data.message);
                        alert('Erro ao cadastrar cliente: ' + data.message);
                    } else {
                        alert('Erro inesperado ao cadastrar cliente. Tente novamente.');
                    }
                })
                .catch(error => {
                    console.error('Erro na requisição de salvar cliente (fetch):', error);
                    alert('Erro ao conectar com o servidor para cadastrar cliente. Verifique o console para mais detalhes.');
                });
            });

            // Função debounce para limitar a frequência de chamadas da API de busca
            function debounce(func, delay) {
                let timeout;
                return function(...args) {
                    console.log('Debounce acionado. Delay:', delay);
                    const context = this;
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(context, args), delay);
                };
            }

            // --- Lógica de Busca e Adição de Produtos ao Carrinho ---
            const searchProdutoInput = document.getElementById('searchProduto');
            const searchResults = document.getElementById('searchResults'); // Este é para produtos
            const carrinhoItems = document.getElementById('carrinhoItems');
            const valorTotalSpan = document.getElementById('valorTotal');
            const descontoValorInput = document.getElementById('descontoValor');
            const descontoPercentualInput = document.getElementById('descontoPercentual');

            let itemsCarrinho = [];
            let totalGeralBaseVenda = 0; // Variável global para armazenar o total após descontos, antes de juros do boleto
            console.log(`Global totalGeralBaseVenda inicializado: ${totalGeralBaseVenda}`); // DEBUG

            // Função para buscar produtos
            searchProdutoInput.addEventListener('input', debounce(function() {
                const query = searchProdutoInput.value.trim();
                console.log(`Buscando produtos para query: "${query}"`);
                if (query.length < 3) {
                    searchResults.innerHTML = '';
                    console.log('Query de produto muito curta, limpando resultados.');
                        return;
                    }

                console.log(`Iniciando fetch para /produtos/search?q=${query}`);
                fetch(`/produtos/search?q=${query}`)
                    .then(response => {
                        console.log('Resposta da busca de produtos recebida.', response);
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('Dados recebidos da busca de produtos:', data);
                        searchResults.innerHTML = '';
                                if (data.length > 0) {
                            data.forEach(produto => {
                                const item = document.createElement('a');
                                item.href = '#';
                                item.classList.add('list-group-item', 'list-group-item-action');
                                item.textContent = `${produto.nome} (R$ ${parseFloat(produto.preco).toLocaleString('pt-BR', {minimumFractionDigits: 2})})`;
                                item.dataset.produto = JSON.stringify(produto); // Armazena todos os dados do produto
                                item.addEventListener('click', function(e) {
                    e.preventDefault();
                                    const produtoSelecionado = JSON.parse(this.dataset.produto);
                                    adicionarProdutoAoCarrinho(produtoSelecionado);
                                    searchResults.innerHTML = ''; // Limpa os resultados após a seleção
                                    searchProdutoInput.value = ''; // Limpa o campo de busca
                                });
                                searchResults.appendChild(item);
                            });
                            } else {
                            searchResults.innerHTML = '<div class="list-group-item">Nenhum produto encontrado.</div>';
                            console.log('Nenhum produto encontrado para a query de produto.');
                        }
                    })
                    .catch(error => {
                        console.error('Erro ao buscar produtos (fetch):', error);
                        searchResults.innerHTML = '<div class="list-group-item text-danger">Erro ao buscar produtos.</div>';
                    });
            }, 300));

            // Função para adicionar produto ao carrinho
            function adicionarProdutoAoCarrinho(produto) {
                const existingItemIndex = itemsCarrinho.findIndex(item => item.id === produto.id);

                if (existingItemIndex > -1) {
                    itemsCarrinho[existingItemIndex].quantidade++;
                    console.log(`Quantidade do produto ${produto.nome} atualizada para ${itemsCarrinho[existingItemIndex].quantidade}`);
                } else {
                    itemsCarrinho.push({ ...produto, quantidade: 1 });
                    console.log(`Produto ${produto.nome} adicionado ao carrinho.`);
                }
                renderizarCarrinho();
            }

            // Função para remover item do carrinho
            function removerItemDoCarrinho(produtoId) {
                itemsCarrinho = itemsCarrinho.filter(item => item.id !== produtoId);
                console.log(`Produto com ID ${produtoId} removido do carrinho.`);
                renderizarCarrinho();
            }

            // Função para renderizar/atualizar o carrinho na tela
            function renderizarCarrinho() {
                carrinhoItems.innerHTML = '';
                let totalGeral = 0;

                if (itemsCarrinho.length === 0) {
                    carrinhoItems.innerHTML = '<tr><td colspan="5" class="text-center">Nenhum item no carrinho.</td></tr>';
                    valorTotalSpan.textContent = 'R$ 0,00';
                    valorInicialBoleto.textContent = 'R$ 0,00';
                    valorParcelasBoleto.textContent = 'R$ 0,00';
                    valorTotalComJurosBoleto.textContent = 'R$ 0,00';
                    console.log('Carrinho vazio. Totais resetados.');
                    return;
                }

                itemsCarrinho.forEach(item => {
                    const subtotal = item.quantidade * item.preco;
                    totalGeral += subtotal;

                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${item.nome}</td>
                        <td>
                            <input type="number" class="form-control form-control-sm" value="${item.quantidade}" min="1" data-produto-id="${item.id}" onchange="atualizarQuantidadeCarrinho(this)" style="width: 80px;">
                        </td>
                        <td>R$ ${parseFloat(item.preco).toLocaleString('pt-BR', {minimumFractionDigits: 2})}</td>
                        <td>R$ ${subtotal.toLocaleString('pt-BR', {minimumFractionDigits: 2})}</td>
                        <td>
                            <button type="button" class="btn btn-danger btn-sm" onclick="removerItemDoCarrinho(${item.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    `;
                    carrinhoItems.appendChild(row);
                });
                console.log(`Renderizando carrinho: Total dos itens (sem desconto) = R$ ${totalGeral.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`);

                // Aplicar descontos
                let descontoTotal = 0;
                const valorDesconto = parseFloat(descontoValorInput.value) || 0;
                const percentualDesconto = parseFloat(descontoPercentualInput.value) || 0;
                console.log(`Desconto (R$): ${valorDesconto}, Desconto (%): ${percentualDesconto}`);

                descontoTotal = valorDesconto + (totalGeral * (percentualDesconto / 100));
                totalGeral -= descontoTotal;
                console.log(`Total de desconto aplicado: R$ ${descontoTotal.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`);
                console.log(`Total Geral após desconto: R$ ${totalGeral.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`);

                totalGeralBaseVenda = totalGeral; // Atualiza a variável global com o total base
                console.log(`totalGeralBaseVenda após renderizarCarrinho: ${totalGeralBaseVenda}`); // DEBUG

                // Atualizar cálculo do boleto e o total principal
                if (tipoPagamento.value === 'boleto') {
                    calcularBoleto(); // Chama sem argumento, usará a global totalGeralBaseVenda
                } else {
                    valorTotalSpan.textContent = `R$ ${totalGeralBaseVenda.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                }
            }

            // Função para atualizar quantidade diretamente do input
            window.atualizarQuantidadeCarrinho = function(inputElement) {
                const produtoId = parseInt(inputElement.dataset.produtoId);
                const novaQuantidade = parseInt(inputElement.value);

                const itemIndex = itemsCarrinho.findIndex(item => item.id === produtoId);
                if (itemIndex > -1 && novaQuantidade > 0) {
                    itemsCarrinho[itemIndex].quantidade = novaQuantidade;
                    console.log(`Quantidade do produto ID ${produtoId} atualizada para ${novaQuantidade}`);
                } else if (novaQuantidade <= 0) {
                    removerItemDoCarrinho(produtoId);
                }
                renderizarCarrinho();
            };

            // Event listeners para os campos de desconto
            descontoValorInput.addEventListener('input', function() {
                renderizarCarrinho();
                calcularTroco(); // Recalcular troco
            });
            descontoPercentualInput.addEventListener('input', function() {
                renderizarCarrinho();
                calcularTroco(); // Recalcular troco
            });

            // Lógica para Tipo de Pagamento
            const tipoPagamento = document.getElementById('tipoPagamento');
            const parcelasCartaoOptions = document.getElementById('parcelasCartaoOptions');
            const boletoOptions = document.getElementById('boletoOptions');
            const melhorDiaDiv = document.getElementById('melhorDiaDiv');
            const trocoDiv = document.getElementById('trocoDiv');

            function togglePagamentoOptions() {
                parcelasCartaoOptions.style.display = 'none';
                boletoOptions.style.display = 'none';
                melhorDiaDiv.style.display = 'none';
                trocoDiv.style.display = 'none';

                if (tipoPagamento.value === 'cartao_credito') {
                    parcelasCartaoOptions.style.display = 'block';
                } else if (tipoPagamento.value === 'boleto') {
                    boletoOptions.style.display = 'block';
                    melhorDiaDiv.style.display = 'block';
                } else if (tipoPagamento.value === 'dinheiro') {
                    trocoDiv.style.display = 'block';
                }
            }
            tipoPagamento.addEventListener('change', function() {
                togglePagamentoOptions();
                renderizarCarrinho(); // Garante que o total seja recalculado e exibido corretamente ao mudar o tipo
                calcularTroco(); // Recalcular troco quando mudar o tipo de pagamento
                // Lógica para resetar campos de boleto se o tipo de pagamento não for boleto
                if (this.value !== 'boleto') {
                    valorInicialBoleto.textContent = 'R$ 0,00';
                    valorParcelasBoleto.textContent = 'R$ 0,00';
                    valorTotalComJurosBoleto.textContent = 'R$ 0,00';
                }
            });

            togglePagamentoOptions(); // Chamar ao carregar a página

            // Declaração das variáveis de boleto
            const parcelasBoleto = document.getElementById('parcelasBoleto');
            const jurosPercentualBoleto = document.getElementById('jurosPercentualBoleto');
            const valorInicialBoleto = document.getElementById('valorInicialBoleto');
            const valorParcelasBoleto = document.getElementById('valorParcelasBoleto');
            const valorTotalComJurosBoleto = document.getElementById('valorTotalComJurosBoleto');

            // Event listeners para os campos de boleto
            parcelasBoleto.addEventListener('input', function() {
                if (tipoPagamento.value === 'boleto') {
                    calcularBoleto(); // Chama sem argumento
                    calcularTroco(); // Recalcular troco
                }
            });

            jurosPercentualBoleto.addEventListener('input', function() {
                if (tipoPagamento.value === 'boleto') {
                    calcularBoleto(); // Chama sem argumento
                    calcularTroco(); // Recalcular troco
                }
            });

            // Função de cálculo para Boleto
            function calcularBoleto() {
                console.log(`Debug: totalGeralBaseVenda no início de calcularBoleto: ${totalGeralBaseVenda}`); // DEBUG
                // Usa a variável global totalGeralBaseVenda como base
                let totalVenda = totalGeralBaseVenda;
                let numParcelas = parseInt(parcelasBoleto.value) || 1;
                let juros = parseFloat(jurosPercentualBoleto.value) || 0;

                console.log(`calcularBoleto - totalVenda (base): R$ ${totalVenda}, Parcelas: ${numParcelas}, Juros: ${juros}%`);

                let valorComJuros = totalVenda * (1 + (juros / 100));
                let valorParcela = valorComJuros / numParcelas;

                valorInicialBoleto.textContent = `R$ ${totalVenda.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                valorParcelasBoleto.textContent = `R$ ${valorParcela.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                valorTotalComJurosBoleto.textContent = `R$ ${valorComJuros.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;

                if (tipoPagamento.value === 'boleto') {
                    valorTotalSpan.textContent = `R$ ${valorComJuros.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                }
            }

            // Função para calcular troco
            function calcularTroco() {
                const valorRecebido = parseFloat(document.getElementById('valorRecebido').value) || 0;
                const valorTotal = parseFloat(valorTotalSpan.textContent.replace('R$', '').replace('.', '').replace(',', '.').trim()) || 0;
                const trocoElement = document.getElementById('valorTroco');
                
                if (valorRecebido > 0) {
                    const troco = valorRecebido - valorTotal;
                    if (troco >= 0) {
                        trocoElement.value = `R$ ${troco.toFixed(2).replace('.', ',')}`;
                        trocoElement.style.backgroundColor = '#d4edda'; // Verde claro para troco positivo
                    } else {
                        trocoElement.value = `Faltam R$ ${Math.abs(troco).toFixed(2).replace('.', ',')}`;
                        trocoElement.style.backgroundColor = '#f8d7da'; // Vermelho claro para valor insuficiente
                    }
                } else {
                    trocoElement.value = '';
                    trocoElement.style.backgroundColor = '#e9ecef';
                }
            }

            // Event listener para o campo de valor recebido
            const valorRecebidoInput = document.getElementById('valorRecebido');
            if (valorRecebidoInput) {
                valorRecebidoInput.addEventListener('input', calcularTroco);
            }

            // Lógica para o botão Finalizar Venda (pop-up e PDF - implementação futura)
            const btnFinalizar = document.getElementById('btnFinalizarOperacao');
            var modalEmitirNfe = new bootstrap.Modal(document.getElementById('modalEmitirNfe'));
            var btnSimEmitirNfe = document.getElementById('btnSimEmitirNfe');
            var vendaId = null;

            btnFinalizar.addEventListener('click', function(e) {
                e.preventDefault();

                // Coletar dados do formulário
                const clienteId = document.getElementById('clienteId').value || null;
                const descontoValor = parseFloat(document.getElementById('descontoValor').value) || 0;
                const descontoPercentual = parseFloat(document.getElementById('descontoPercentual').value) || 0;
                const tipoPagamentoValue = document.getElementById('tipoPagamento').value;
                let parcelas = 1;
                if (tipoPagamentoValue === 'cartao_credito') {
                    parcelas = parseInt(document.getElementById('parcelasCartao').value) || 1;
                } else if (tipoPagamentoValue === 'boleto') {
                    parcelas = parseInt(document.getElementById('parcelasBoleto').value) || 1;
                }
                const jurosPercentual = parseFloat(document.getElementById('jurosPercentualBoleto').value) || 0;
                const melhorDiaVencimento = parseInt(document.getElementById('melhorDiaVencimento').value) || 10;
                const valorTotal = parseFloat(valorTotalSpan.textContent.replace('R$', '').replace('.', '').replace(',', '.').trim());

                const itemsParaBackend = itemsCarrinho.map(item => ({
                    produto_id: item.id,
                    quantidade: item.quantidade,
                    preco_unitario: item.preco,
                    subtotal: item.quantidade * item.preco
                }));

                const tipoOperacao = document.getElementById('radioOrcamento').checked ? 'orcamento' : 'venda';

                const postData = {
                    tipo: tipoOperacao,
                    cliente_id: clienteId,
                    desconto_valor: descontoValor,
                    desconto_percentual: descontoPercentual,
                    tipo_pagamento: tipoPagamentoValue,
                    parcelas: parcelas,
                    juros_percentual: jurosPercentual,
                    valor_total: valorTotal,
                    items: itemsParaBackend,
                    melhor_dia_vencimento: melhorDiaVencimento
                };

                fetch('/vendas', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(postData)
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.venda_id) {
                        vendaId = data.venda_id;
                        modalEmitirNfe.show();
                    } else {
                        alert(data.message || 'Erro ao finalizar venda.');
                    }
                });
            });

            btnSimEmitirNfe.addEventListener('click', function() {
                if (!vendaId) return;
                fetch(`/vendas/${vendaId}/emitir-nfe`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ venda_id: vendaId })
                })
                .then(res => res.json())
                .then(data => {
                    console.log('Resposta da emissão de NFe:', data); // LOG PARA DIAGNÓSTICO
                    if (data.success) {
                        // Exibe mensagem de sucesso
                        let msg = 'NFe emitida com sucesso!';
                        const alertDiv = document.createElement('div');
                        alertDiv.className = 'alert alert-success';
                        alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; left:50%; transform:translateX(-50%);';
                        alertDiv.textContent = msg;
                        document.body.insertAdjacentHTML('afterbegin', alertDiv.outerHTML);
                        
                        // Remove a mensagem após 3 segundos
                        setTimeout(() => {
                            const alertElement = document.querySelector('.alert-success[style*="position:fixed"]');
                            if (alertElement) {
                                alertElement.remove();
                            }
                        }, 3000);
                        
                        // Após emissão da NFe, baixar automaticamente o PDF
                        if (data.success && vendaId) {
                            console.log('Tentando baixar PDF para venda ID:', vendaId);
                            setTimeout(function() {
                                // Tentar download local primeiro (Hostgator)
                                console.log('Tentando download local do PDF...');
                                fetch(`/nfe/pdf/${vendaId}`)
                                    .then(response => {
                                        if (response.ok) {
                                            return response.blob();
                                        } else {
                                            throw new Error('PDF não encontrado localmente');
                                        }
                                    })
                                    .then(blob => {
                                        const url = window.URL.createObjectURL(blob);
                                        const a = document.createElement('a');
                                        a.style.display = 'none';
                                        a.href = url;
                                        a.download = `danfe_${vendaId}.pdf`;
                                        document.body.appendChild(a);
                                        a.click();
                                        window.URL.revokeObjectURL(url);
                                        document.body.removeChild(a);
                                        console.log('PDF baixado com sucesso do servidor local!');
                                    })
                                    .catch(error => {
                                        console.error('Erro ao baixar PDF local:', error);
                                        // Fallback: tentar VPS
                                        console.log('Tentando download da VPS...');
                                        fetch(`https://31.97.245.161/api/nfe/danfe/${vendaId}`)
                                            .then(response => response.blob())
                                            .then(blob => {
                                                const url = window.URL.createObjectURL(blob);
                                                const a = document.createElement('a');
                                                a.style.display = 'none';
                                                a.href = url;
                                                a.download = `danfe_${vendaId}.pdf`;
                                                document.body.appendChild(a);
                                                a.click();
                                                window.URL.revokeObjectURL(url);
                                                document.body.removeChild(a);
                                                console.log('PDF baixado com sucesso da VPS!');
                                            })
                                            .catch(vpsError => {
                                                console.error('Erro ao baixar PDF da VPS:', vpsError);
                                                alert('Erro ao baixar PDF. VPS pode estar offline.');
                                            });
                                    });
                                
                                // Baixar XML também
                                setTimeout(() => {
                                    console.log('Tentando download local do XML...');
                                    fetch(`/nfe/xml/${vendaId}`)
                                        .then(response => {
                                            if (response.ok) {
                                                return response.blob();
                                            } else {
                                                throw new Error('XML não encontrado localmente');
                                            }
                                        })
                                        .then(blob => {
                                            const url = window.URL.createObjectURL(blob);
                                            const a = document.createElement('a');
                                            a.style.display = 'none';
                                            a.href = url;
                                            a.download = `nfe_${vendaId}.xml`;
                                            document.body.appendChild(a);
                                            a.click();
                                            window.URL.revokeObjectURL(url);
                                            document.body.removeChild(a);
                                            console.log('XML baixado com sucesso do servidor local!');
                                        })
                                        .catch(error => {
                                            console.error('Erro ao baixar XML local:', error);
                                            // Fallback: tentar VPS
                                            console.log('Tentando download do XML da VPS...');
                                            fetch(`https://31.97.245.161/api/nfe/xml/${vendaId}`)
                                                .then(response => response.blob())
                                                .then(blob => {
                                                    const url = window.URL.createObjectURL(blob);
                                                    const a = document.createElement('a');
                                                    a.style.display = 'none';
                                                    a.href = url;
                                                    a.download = `nfe_${vendaId}.xml`;
                                                    document.body.appendChild(a);
                                                    a.click();
                                                    window.URL.revokeObjectURL(url);
                                                    document.body.removeChild(a);
                                                    console.log('XML baixado com sucesso da VPS!');
                                                })
                                                .catch(vpsError => {
                                                    console.error('Erro ao baixar XML da VPS:', vpsError);
                                                    alert('Erro ao baixar XML. VPS pode estar offline.');
                                                });
                                        });
                                }, 1000);
                            
                            document.getElementById('btnEnviarNfeEmail').style.display = 'block';
                            // mostrarBotaoDanfe(vendaId); // Comentado - função não existe
                        } else {
                            console.log('Erro: data.success =', data.success, 'vendaId =', vendaId);
                            document.getElementById('btnEnviarNfeEmail').style.display = 'none';
                            btnBaixarDanfeOficial.style.display = 'none'; // Esconde o botão se não houver vendaId
                        }
                    } else {
                        console.log('Erro na emissão:', data.message);
                        alert(data.message || 'Erro ao gerar NFe.');
                    }
                })
                .catch(error => {
                    console.error('Erro na requisição:', error);
                    alert('Erro na requisição: ' + error.message);
                });
                modalEmitirNfe.hide();
            });

            var btnNaoEmitirNfe = document.getElementById('btnNaoEmitirNfe');
            btnNaoEmitirNfe.addEventListener('click', function() {
                if (!vendaId) return;
                
                // Mostrar mensagem de sucesso
                const alertDiv = document.createElement('div');
                alertDiv.className = 'alert alert-success';
                alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; left:50%; transform:translateX(-50%);';
                alertDiv.textContent = 'Venda finalizada com sucesso!';
                document.body.insertAdjacentHTML('afterbegin', alertDiv.outerHTML);
                
                // Remove a mensagem após 3 segundos
                setTimeout(() => {
                    const alertElement = document.querySelector('.alert-success[style*="position:fixed"]');
                    if (alertElement) {
                        alertElement.remove();
                    }
                }, 3000);
                
                // Perguntar se quer enviar por email
                setTimeout(function() {
                    const enviarEmail = confirm('Deseja enviar o comprovante por email?');
                    if (enviarEmail) {
                        const emailPara = prompt('Digite o email do destinatário:', selectedClientEmail || '');
                        if (emailPara) {
                            fetch(`/vendas/${vendaId}/enviar-pdf-email`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ email_para: emailPara })
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    alert('Comprovante enviado por email com sucesso!');
                                } else {
                                    alert('Erro ao enviar email: ' + (data.message || 'Erro desconhecido'));
                                }
                            })
                            .catch(error => {
                                alert('Erro ao enviar email: ' + error.message);
                            });
                        }
                    }
                }, 1000);
                
                // Baixar comprovante de compra
                setTimeout(function() {
                    fetch(`/vendas/${vendaId}/comprovante-pdf`)
                        .then(response => {
                            if (response.ok) {
                                return response.blob();
                            } else {
                                throw new Error('Comprovante não encontrado');
                            }
                        })
                        .then(blob => {
                            const url = window.URL.createObjectURL(blob);
                            const a = document.createElement('a');
                            a.style.display = 'none';
                            a.href = url;
                            a.download = `comprovante_venda_${vendaId}.pdf`;
                            document.body.appendChild(a);
                            a.click();
                            window.URL.revokeObjectURL(url);
                            document.body.removeChild(a);
                        })
                        .catch(error => {
                            alert('Erro ao baixar comprovante: ' + error.message);
                        });
                }, 500);
            });

            // Event listener para o botão de Enviar por E-mail
            btnEnviarEmail.addEventListener('click', async function() {
                if (!ultimoIdVendaOrcamento) {
                    alert('Nenhuma venda/orçamento foi finalizado recentemente para enviar por e-mail.');
                    return;
                }
                const emailPara = prompt('Por favor, digite o e-mail do destinatário:', selectedClientEmail || '');
                if (!emailPara) {
                    alert('Envio cancelado. E-mail não fornecido.');
                    return;
                }
                try {
                    // Buscar dados da venda para saber se tem NFe
                    const vendaResp = await fetch(`/vendas/${ultimoIdVendaOrcamento}/dados`);
                    const vendaData = await vendaResp.json();
                    let urlEnvio;
                    if (vendaData && vendaData.tem_nfe) {
                        urlEnvio = `/vendas/${ultimoIdVendaOrcamento}/enviar-nfe-email`;
                    } else {
                        urlEnvio = `/vendas/${ultimoIdVendaOrcamento}/enviar-pdf-email`;
                    }
                    const response = await fetch(urlEnvio, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({ email_para: emailPara })
                    });
                    const data = await response.json();
                    if (response.ok) {
                        alert(data.message);
                    } else {
                        let errorMessage = 'Erro ao enviar e-mail.';
                        if (data.errors) {
                            errorMessage += '\n';
                            for (const key in data.errors) {
                                errorMessage += `- ${data.errors[key].join(', ')}\n`;
                            }
                        } else if (data.message) {
                            errorMessage = data.message;
                        }
                        alert(errorMessage);
                    }
                } catch (error) {
                    console.error('Erro na requisição de envio de e-mail:', error);
                    alert('Ocorreu um erro ao tentar enviar o e-mail. Verifique o console para mais detalhes.');
                }
            });

            // Event listener para o botão de Enviar por WhatsApp
            btnEnviarWhatsapp.addEventListener('click', function() {
                alert('Essa função está em desenvolvimento e estará disponível em breve.');
            });

            // Botão para enviar NFe por e-mail
            btnEnviarNfeEmail.addEventListener('click', async function() {
                const emailPara = prompt('Por favor, digite o e-mail do destinatário:', selectedClientEmail || '');
                if (!emailPara) return;
                const response = await fetch(`/vendas/${vendaId}/enviar-nfe-email`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                    body: JSON.stringify({ email_para: emailPara })
                });
                const result = await response.json();
                alert(result.message || 'NFe enviada por e-mail!');
            });
        });
    </script>

    @if(session('success'))
        <div class="alert alert-success" id="successAlert">
            {{ session('success') }}
            @if(session('xml_download'))
                <br>
                <a href="{{ session('xml_download') }}" class="btn btn-primary mt-2" target="_blank">
                    <i class="fas fa-download"></i> Baixar XML da NFC-e
                </a>
            @endif
        </div>
        <script>
            // Remove a mensagem de sucesso após 3 segundos
            setTimeout(function() {
                const successAlert = document.getElementById('successAlert');
                if (successAlert) {
                    successAlert.remove();
                }
            }, 3000);
        </script>
    @endif
@endsection 