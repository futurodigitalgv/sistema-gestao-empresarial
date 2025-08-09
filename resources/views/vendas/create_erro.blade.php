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

                <!-- Campo de Troco para Pagamento em Dinheiro -->
                <div id="trocoDiv" style="display: none;">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label for="valorRecebido" class="form-label">Valor Recebido (R$)</label>
                            <input type="number" step="0.01" class="form-control" id="valorRecebido" placeholder="0,00">
                        </div>
                        <div class="col-md-6">
                            <label for="valorTroco" class="form-label">Troco (R$)</label>
                            <input type="text" class="form-control" id="valorTroco" readonly style="background-color: #e9ecef;">
                        </div>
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
                                    <label for="clienteIe" class="form-label">Inscrição Estadual (IE)</label>
                                    <input type="text" class="form-control" id="clienteIe" placeholder="Ex: 46123800027">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="clienteEmail" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="clienteEmail">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="clienteTelefone" class="form-label">Telefone</label>
                                    <input type="text" class="form-control" id="clienteTelefone">
                                </div>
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

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                console.log("Script de vendas carregado com sucesso!");

                // Variáveis globais
                let clienteModal;
                let ultimoIdVendaOrcamento = null;
                let selectedClientEmail = null;
                let selectedClientId = null;
                let vendaId = null;
                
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
                            const formCliente = document.getElementById('formCliente');
                            if (formCliente) {
                                formCliente.reset();
                            }
                            selectedClientEmail = null;
                            clienteModal.show();
                        });
                    }
                }

                // Função debounce
                function debounce(func, delay) {
                    let timeout;
                    return function(...args) {
                        const context = this;
                        clearTimeout(timeout);
                        timeout = setTimeout(function() {
                            func.apply(context, args);
                        }, delay);
                    };
                }

                // Busca de clientes
                const searchClienteInput = document.getElementById('searchCliente');
                const clientSearchResults = document.getElementById('clientSearchResults');
                const clienteIdInput = document.getElementById('clienteId');
                const clienteSelecionadoSpan = document.getElementById('clienteSelecionado');

                searchClienteInput.addEventListener('input', debounce(async function(e) {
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
                                item.dataset.cliente = JSON.stringify(cliente);
                                item.addEventListener('click', function(e) {
                                    e.preventDefault();
                                    const clienteSelecionadoData = JSON.parse(this.dataset.cliente);
                                    clienteIdInput.value = clienteSelecionadoData.id;
                                    selectedClientId = clienteSelecionadoData.id;
                                    let clienteInfo = `Cliente Selecionado: ${clienteSelecionadoData.nome}`;
                                    if (clienteSelecionadoData.cpf_cnpj) {
                                        clienteInfo += ` (${clienteSelecionadoData.cpf_cnpj})`;
                                    }
                                    clienteSelecionadoSpan.textContent = clienteInfo;
                                    selectedClientEmail = clienteSelecionadoData.email || null;
                                    clientSearchResults.innerHTML = '';
                                    searchClienteInput.value = '';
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

                // Salvar cliente
                const formCliente = document.getElementById('formCliente');
                formCliente.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const clienteData = {
                        nome: document.getElementById('clienteNome').value,
                        cpf_cnpj: document.getElementById('clienteCpfCnpj').value,
                        ie: document.getElementById('clienteIe').value,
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
                        _token: '{{ csrf_token() }}'
                    };

                    fetch('/clientes', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify(clienteData)
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.json().then(err => { throw err; });
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success && data.cliente) {
                            clienteIdInput.value = data.cliente.id;
                            selectedClientId = data.cliente.id;
                            let clienteInfo = `Cliente Selecionado: ${data.cliente.nome}`;
                            if (data.cliente.cpf_cnpj) {
                                clienteInfo += ` (${data.cliente.cpf_cnpj})`;
                            }
                            clienteSelecionadoSpan.textContent = clienteInfo;
                            selectedClientEmail = data.cliente.email || null;
                            clienteModal.hide();
                            alert('Cliente cadastrado com sucesso!');
                            // toggleSendButtons(true); // Removido
                        } else if (data.message) {
                            alert('Erro ao cadastrar cliente: ' + data.message);
                        } else {
                            alert('Erro inesperado ao cadastrar cliente. Tente novamente.');
                        }
                    })
                    .catch(error => {
                        console.error('Erro na requisição de salvar cliente:', error);
                        alert('Erro ao conectar com o servidor para cadastrar cliente.');
                    });
                });

                // Busca de produtos
                const searchProdutoInput = document.getElementById('searchProduto');
                const searchResults = document.getElementById('searchResults');
                const carrinhoItems = document.getElementById('carrinhoItems');
                const valorTotalSpan = document.getElementById('valorTotal');
                const descontoValorInput = document.getElementById('descontoValor');
                const descontoPercentualInput = document.getElementById('descontoPercentual');

                let itemsCarrinho = [];
                let totalGeralBaseVenda = 0;

                searchProdutoInput.addEventListener('input', debounce(function() {
                    const query = searchProdutoInput.value.trim();
                    if (query.length < 3) {
                        searchResults.innerHTML = '';
                        return;
                    }

                    fetch(`/produtos/search?q=${query}`)
                        .then(response => {
                            if (!response.ok) {
                                throw new Error(`HTTP error! status: ${response.status}`);
                            }
                            return response.json();
                        })
                        .then(data => {
                            searchResults.innerHTML = '';
                            if (data.length > 0) {
                                data.forEach(produto => {
                                    const item = document.createElement('a');
                                    item.href = '#';
                                    item.classList.add('list-group-item', 'list-group-item-action');
                                    item.textContent = `${produto.nome} (R$ ${parseFloat(produto.preco).toLocaleString('pt-BR', {minimumFractionDigits: 2})})`;
                                    item.dataset.produto = JSON.stringify(produto);
                                    item.addEventListener('click', function(e) {
                                        e.preventDefault();
                                        const produtoSelecionado = JSON.parse(this.dataset.produto);
                                        adicionarProdutoAoCarrinho(produtoSelecionado);
                                        searchResults.innerHTML = '';
                                        searchProdutoInput.value = '';
                                    });
                                    searchResults.appendChild(item);
                                });
                            } else {
                                searchResults.innerHTML = '<div class="list-group-item">Nenhum produto encontrado.</div>';
                            }
                        })
                        .catch(error => {
                            console.error('Erro ao buscar produtos:', error);
                            searchResults.innerHTML = '<div class="list-group-item text-danger">Erro ao buscar produtos.</div>';
                        });
                }, 300));

                function adicionarProdutoAoCarrinho(produto) {
                    const existingItemIndex = itemsCarrinho.findIndex(item => item.id === produto.id);

                    if (existingItemIndex > -1) {
                        itemsCarrinho[existingItemIndex].quantidade++;
                    } else {
                        itemsCarrinho.push({ ...produto, quantidade: 1 });
                    }
                    renderizarCarrinho();
                }

                function removerItemDoCarrinho(produtoId) {
                    itemsCarrinho = itemsCarrinho.filter(item => item.id !== produtoId);
                    renderizarCarrinho();
                }

                function renderizarCarrinho() {
                    carrinhoItems.innerHTML = '';
                    let totalGeral = 0;

                    if (itemsCarrinho.length === 0) {
                        carrinhoItems.innerHTML = '<tr><td colspan="5" class="text-center">Nenhum item no carrinho.</td></tr>';
                        valorTotalSpan.textContent = 'R$ 0,00';
                        valorInicialBoleto.textContent = 'R$ 0,00';
                        valorParcelasBoleto.textContent = 'R$ 0,00';
                        valorTotalComJurosBoleto.textContent = 'R$ 0,00';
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

                    let descontoTotal = 0;
                    const valorDesconto = parseFloat(descontoValorInput.value) || 0;
                    const percentualDesconto = parseFloat(descontoPercentualInput.value) || 0;

                    descontoTotal = valorDesconto + (totalGeral * (percentualDesconto / 100));
                    totalGeral -= descontoTotal;

                    totalGeralBaseVenda = totalGeral;

                    if (tipoPagamento.value === 'boleto') {
                        calcularBoleto();
                    } else {
                        valorTotalSpan.textContent = `R$ ${totalGeralBaseVenda.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                    }
                }

                window.atualizarQuantidadeCarrinho = function(inputElement) {
                    const produtoId = parseInt(inputElement.dataset.produtoId);
                    const novaQuantidade = parseInt(inputElement.value);

                    const itemIndex = itemsCarrinho.findIndex(item => item.id === produtoId);
                    if (itemIndex > -1 && novaQuantidade > 0) {
                        itemsCarrinho[itemIndex].quantidade = novaQuantidade;
                    } else if (novaQuantidade <= 0) {
                        removerItemDoCarrinho(produtoId);
                    }
                    renderizarCarrinho();
                };

                window.removerItemDoCarrinho = function(produtoId) {
                    removerItemDoCarrinho(produtoId);
                };

                descontoValorInput.addEventListener('input', function() {
                    renderizarCarrinho();
                    calcularTroco(); // Recalcular troco
                });
                descontoPercentualInput.addEventListener('input', function() {
                    renderizarCarrinho();
                    calcularTroco(); // Recalcular troco
                });

                // Tipo de Pagamento
                const tipoPagamento = document.getElementById('tipoPagamento');
                const parcelasCartaoOptions = document.getElementById('parcelasCartaoOptions');
                const boletoOptions = document.getElementById('boletoOptions');
                const trocoDiv = document.getElementById('trocoDiv');

                function togglePagamentoOptions() {
                    parcelasCartaoOptions.style.display = 'none';
                    boletoOptions.style.display = 'none';
                    trocoDiv.style.display = 'none';

                    if (tipoPagamento.value === 'cartao_credito') {
                        parcelasCartaoOptions.style.display = 'block';
                    } else if (tipoPagamento.value === 'boleto') {
                        boletoOptions.style.display = 'block';
                    } else if (tipoPagamento.value === 'dinheiro') {
                        trocoDiv.style.display = 'block';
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

                tipoPagamento.addEventListener('change', function() {
                    togglePagamentoOptions();
                    renderizarCarrinho();
                    calcularTroco(); // Recalcular troco quando mudar o tipo de pagamento
                    if (this.value !== 'boleto') {
                        valorInicialBoleto.textContent = 'R$ 0,00';
                        valorParcelasBoleto.textContent = 'R$ 0,00';
                        valorTotalComJurosBoleto.textContent = 'R$ 0,00';
                    }
                });

                togglePagamentoOptions();

                // Variáveis de boleto
                const parcelasBoleto = document.getElementById('parcelasBoleto');
                const jurosPercentualBoleto = document.getElementById('jurosPercentualBoleto');
                const valorInicialBoleto = document.getElementById('valorInicialBoleto');
                const valorParcelasBoleto = document.getElementById('valorParcelasBoleto');
                const valorTotalComJurosBoleto = document.getElementById('valorTotalComJurosBoleto');

                parcelasBoleto.addEventListener('input', function() {
                    if (tipoPagamento.value === 'boleto') {
                        calcularBoleto();
                        calcularTroco(); // Recalcular troco
                    }
                });

                jurosPercentualBoleto.addEventListener('input', function() {
                    if (tipoPagamento.value === 'boleto') {
                        calcularBoleto();
                        calcularTroco(); // Recalcular troco
                    }
                });

                function calcularBoleto() {
                    let totalVenda = totalGeralBaseVenda;
                    let numParcelas = parseInt(parcelasBoleto.value) || 1;
                    let juros = parseFloat(jurosPercentualBoleto.value) || 0;

                    let valorComJuros = totalVenda * (1 + (juros / 100));
                    let valorParcela = valorComJuros / numParcelas;

                    valorInicialBoleto.textContent = `R$ ${totalVenda.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                    valorParcelasBoleto.textContent = `R$ ${valorParcela.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                    valorTotalComJurosBoleto.textContent = `R$ ${valorComJuros.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;

                    if (tipoPagamento.value === 'boleto') {
                        valorTotalSpan.textContent = `R$ ${valorComJuros.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                    }
                }

                // Finalizar Venda
                const btnFinalizar = document.getElementById('btnFinalizarOperacao');
                var modalEmitirNfe = new bootstrap.Modal(document.getElementById('modalEmitirNfe'));
                var btnSimEmitirNfe = document.getElementById('btnSimEmitirNfe');

                btnFinalizar.addEventListener('click', function(e) {
                    e.preventDefault();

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

                    // Para vendas, perguntar se quer emitir NFe
                    if (tipoOperacao === 'venda') {
                        modalEmitirNfe.show();
                        
                        // Armazenar dados para usar depois da decisão do usuário
                        window.pendingVendaData = {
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
                        return; // Parar aqui e aguardar decisão do usuário
                    }
                    
                    // Para orçamentos, processar diretamente sem NFe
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
                        melhor_dia_vencimento: melhorDiaVencimento,
                        emitir_nfe: false // Orçamentos não emitem NFe
                    };
                    
                    processarVenda(postData);
                            vendaId = data.venda_id;
                            
                            // Verificar se é venda ou orçamento
                            const tipoOperacao = document.getElementById('radioOrcamento').checked ? 'orcamento' : 'venda';
                            
                            if (tipoOperacao === 'venda') {
                                // Para vendas, verificar se NFe foi emitida com sucesso
                                if (data.sucessoNfe) {
                                    // NFe emitida com sucesso
                                    const alertDiv = document.createElement('div');
                                    alertDiv.className = 'alert alert-success';
                                    alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; left:50%; transform:translateX(-50%);';
                                    alertDiv.textContent = 'Venda finalizada e NFe emitida com sucesso!';
                                    document.body.insertAdjacentHTML('afterbegin', alertDiv.outerHTML);
                                    
                                    setTimeout(function() {
                                        const alertElement = document.querySelector('.alert-success[style*="position:fixed"]');
                                        if (alertElement) {
                                            alertElement.remove();
                                        }
                                    }, 3000);
                                    
                                    // Download automático do PDF da NFe
                                    if (data.pdf_url) {
                                        setTimeout(function() {
                                            fetch(data.pdf_url)
                                                .then(response => {
                                                    if (response.ok) {
                                                        return response.blob();
                                                    } else {
                                                        throw new Error('PDF da NFe não encontrado');
                                                    }
                                                })
                                                .then(blob => {
                                                    const url = window.URL.createObjectURL(blob);
                                                    const a = document.createElement('a');
                                                    a.style.display = 'none';
                                                    a.href = url;
                                                    a.download = `nfe_${vendaId}.pdf`;
                                                    document.body.appendChild(a);
                                                    a.click();
                                                    window.URL.revokeObjectURL(url);
                                                    document.body.removeChild(a);
                                                })
                                                .catch(error => {
                                                    console.error('Erro ao baixar PDF da NFe:', error);
                                                });
                                        }, 1000);
                                    }
                                    
                                    // Perguntar se quer enviar NFe por email
                                    setTimeout(function() {
                                        const enviarEmail = confirm('Deseja enviar a NFe por email?');
                                        if (enviarEmail) {
                                            const emailPara = prompt('Digite o email do destinatário:', selectedClientEmail || '');
                                            if (emailPara) {
                                                fetch(`/vendas/${vendaId}/enviar-nfe-email`, {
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
                                                        alert('NFe enviada por email com sucesso!');
                                                    } else {
                                                        alert('Erro ao enviar NFe por email: ' + (data.message || 'Erro desconhecido'));
                                                    }
                                                    // Atualizar página após enviar email
                                                    window.location.reload();
                                                })
                                                .catch(error => {
                                                    console.error('Erro ao enviar NFe por email:', error);
                                                    alert('Erro ao enviar NFe por email. Tente novamente.');
                                                    // Atualizar página mesmo com erro
                                                    window.location.reload();
                                                });
                                            } else {
                                                // Atualizar página se cancelou o email
                                                window.location.reload();
                                            }
                                        } else {
                                            // Atualizar página se não quis enviar email
                                            window.location.reload();
                                        }
                                    }, 2000);
                                } else {
                                    // NFe falhou - venda foi cancelada automaticamente
                                    const alertDiv = document.createElement('div');
                                    alertDiv.className = 'alert alert-danger';
                                    alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; left:50%; transform:translateX(-50%);';
                                    alertDiv.textContent = '❌ Venda cancelada automaticamente devido a erro na NFe. A venda não foi registrada no sistema.';
                                    document.body.insertAdjacentHTML('afterbegin', alertDiv.outerHTML);
                                    
                                    setTimeout(function() {
                                        const alertElement = document.querySelector('.alert-danger[style*="position:fixed"]');
                                        if (alertElement) {
                                            alertElement.remove();
                                        }
                                    }, 5000);
                                }
                            } else {
                                // Para orçamentos, não mostrar modal de NFe, apenas finalizar
                                const alertDiv = document.createElement('div');
                                alertDiv.className = 'alert alert-success';
                                alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; left:50%; transform:translateX(-50%);';
                                alertDiv.textContent = 'Orçamento finalizado com sucesso!';
                                document.body.insertAdjacentHTML('afterbegin', alertDiv.outerHTML);
                                
                                setTimeout(function() {
                                    const alertElement = document.querySelector('.alert-success[style*="position:fixed"]');
                                    if (alertElement) {
                                        alertElement.remove();
                                    }
                                }, 3000);
                                
                                // Baixar orçamento automaticamente
                                setTimeout(function() {
                                    fetch(`/vendas/${vendaId}/orcamento-pdf`)
                                        .then(response => {
                                            if (response.ok) {
                                                return response.blob();
                                            } else {
                                                throw new Error('Orçamento não encontrado');
                                            }
                                        })
                                        .then(blob => {
                                            const url = window.URL.createObjectURL(blob);
                                            const a = document.createElement('a');
                                            a.style.display = 'none';
                                            a.href = url;
                                            a.download = `orcamento_${vendaId}.pdf`;
                                            document.body.appendChild(a);
                                            a.click();
                                            window.URL.revokeObjectURL(url);
                                            document.body.removeChild(a);
                                        })
                                        .catch(error => {
                                            console.error('Erro ao baixar orçamento:', error);
                                        });
                                }, 500);
                                
                                // Perguntar se quer enviar orçamento por email
                                setTimeout(function() {
                                    const enviarEmail = confirm('Deseja enviar o orçamento por email?');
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
                                                    alert('Orçamento enviado por email com sucesso!');
                                                } else {
                                                    alert('Erro ao enviar orçamento por email: ' + (data.message || 'Erro desconhecido'));
                                                }
                                                // Atualizar página após enviar email
                                                window.location.reload();
                                            })
                                            .catch(error => {
                                                console.error('Erro ao enviar orçamento por email:', error);
                                                alert('Erro ao enviar orçamento por email. Tente novamente.');
                                                // Atualizar página mesmo com erro
                                                window.location.reload();
                                            });
                                        } else {
                                            // Atualizar página se cancelou o email
                                            window.location.reload();
                                        }
                                    } else {
                                        // Atualizar página se não quis enviar email
                                        window.location.reload();
                                    }
                                }, 2000);
                            }
                        } else {
                            // Verificar se é erro de NFe que cancelou a venda
                            if (data.message && data.message.includes('Venda cancelada automaticamente')) {
                                alert('❌ ' + data.message + '\n\nA venda foi cancelada automaticamente e não foi registrada no sistema.');
                            } else {
                                const tipoOperacao = document.getElementById('radioOrcamento').checked ? 'orcamento' : 'venda';
                                const documentoNome = tipoOperacao === 'orcamento' ? 'Orçamento' : 'Venda';
                                alert(data.message || `Erro ao finalizar ${documentoNome}.`);
                            }
                        }
                    });
                });

                // Função para limpar a tela de vendas
                function limparTelaVendas() {
                    // Limpar campos do formulário
                    const produtoId = document.getElementById('produto_id');
                    const quantidade = document.getElementById('quantidade');
                    const precoUnitario = document.getElementById('preco_unitario');
                    const descontoValor = document.getElementById('descontoValor');
                    const descontoPercentual = document.getElementById('descontoPercentual');
                    const tipoPagamento = document.getElementById('tipoPagamento');
                    const clienteNome = document.getElementById('clienteSelecionado');
                    const clienteIdInput = document.getElementById('clienteId');
                    const totalVenda = document.getElementById('valorTotal');
                    const tbody = document.querySelector('#carrinhoItems');
                    
                    // Limpar campos de desconto e pagamento
                    if (produtoId) produtoId.value = '';
                    if (quantidade) quantidade.value = '1';
                    if (precoUnitario) precoUnitario.value = '';
                    if (descontoValor) descontoValor.value = '0';
                    if (descontoPercentual) descontoPercentual.value = '0';
                    if (tipoPagamento) tipoPagamento.value = 'dinheiro';
                    
                    // Limpar campos específicos de pagamento
                    const parcelasCartao = document.getElementById('parcelasCartao');
                    const parcelasBoleto = document.getElementById('parcelasBoleto');
                    const jurosPercentualBoleto = document.getElementById('jurosPercentualBoleto');
                    const melhorDiaVencimento = document.getElementById('melhorDiaVencimento');
                    
                    if (parcelasCartao) parcelasCartao.value = '1';
                    if (parcelasBoleto) parcelasBoleto.value = '1';
                    if (jurosPercentualBoleto) jurosPercentualBoleto.value = '0';
                    if (melhorDiaVencimento) melhorDiaVencimento.value = '10';
                    
                    // Esconder opções de pagamento
                    const parcelasCartaoOptions = document.getElementById('parcelasCartaoOptions');
                    const boletoOptions = document.getElementById('boletoOptions');
                    if (parcelasCartaoOptions) parcelasCartaoOptions.style.display = 'none';
                    if (boletoOptions) boletoOptions.style.display = 'none';
                    
                    // Limpar valores de boleto
                    const valorInicialBoleto = document.getElementById('valorInicialBoleto');
                    const valorParcelasBoleto = document.getElementById('valorParcelasBoleto');
                    const valorTotalComJurosBoleto = document.getElementById('valorTotalComJurosBoleto');
                    
                    if (valorInicialBoleto) valorInicialBoleto.textContent = 'R$ 0,00';
                    if (valorParcelasBoleto) valorParcelasBoleto.textContent = 'R$ 0,00';
                    if (valorTotalComJurosBoleto) valorTotalComJurosBoleto.textContent = 'R$ 0,00';
                    
                    // Limpar tabela de itens
                    if (tbody) {
                        tbody.innerHTML = '';
                    }
                    
                    // Limpar totais
                    if (totalVenda) {
                        totalVenda.textContent = 'R$ 0,00';
                    }
                    
                    // Limpar cliente selecionado
                    selectedClientEmail = '';
                    selectedClientId = null;
                    if (clienteNome) {
                        clienteNome.textContent = '';
                    }
                    if (clienteIdInput) {
                        clienteIdInput.value = '';
                    }
                    
                    // Resetar variáveis
                    vendaId = null;
                    ultimoIdVendaOrcamento = null;
                    
                    // Limpar qualquer alerta de sucesso
                    const alerts = document.querySelectorAll('.alert-success');
                    alerts.forEach(alert => alert.remove());
                    
                    // Esconder botões de NFe
                    const btnEnviarNfeEmail = document.getElementById('btnEnviarNfeEmail');
                    const btnBaixarDanfeOficial = document.getElementById('btnBaixarDanfeOficial');
                    if (btnEnviarNfeEmail) btnEnviarNfeEmail.style.display = 'none';
                    if (btnBaixarDanfeOficial) btnBaixarDanfeOficial.style.display = 'none';
                    
                    // Limpar carrinho de produtos
                    itemsCarrinho = [];
                    totalGeralBaseVenda = 0;
                    if (carrinhoItems) {
                        carrinhoItems.innerHTML = '';
                    }
                    if (valorTotalSpan) {
                        valorTotalSpan.textContent = 'R$ 0,00';
                    }
                    
                    // Limpar campos de busca
                    if (searchProdutoInput) {
                        searchProdutoInput.value = '';
                    }
                    if (searchResults) {
                        searchResults.innerHTML = '';
                    }
                    
                    // Limpar campo de busca de cliente
                    const searchClienteInput = document.getElementById('searchCliente');
                    if (searchClienteInput) {
                        searchClienteInput.value = '';
                    }
                    
                    // Limpar resultados de busca de cliente
                    const searchClienteResults = document.getElementById('clientSearchResults');
                    if (searchClienteResults) {
                        searchClienteResults.innerHTML = '';
                    }
                }

                // Event listeners para o modal de NFe
                btnSimEmitirNfe.addEventListener('click', function() {
                    if (window.pendingVendaData) {
                        const postData = {
                            ...window.pendingVendaData,
                            emitir_nfe: true
                        };
                        
                        processarVenda(postData);
                        modalEmitirNfe.hide();
                        window.pendingVendaData = null;
                    }
                });

                const btnNaoEmitirNfe = document.getElementById('btnNaoEmitirNfe');
                btnNaoEmitirNfe.addEventListener('click', function() {
                    if (window.pendingVendaData) {
                        const postData = {
                            ...window.pendingVendaData,
                            emitir_nfe: false
                        };
                        
                        processarVenda(postData);
                        window.pendingVendaData = null;
                    }
                });

                // Função para processar a venda
                function processarVenda(postData) {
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
                            
                            // Verificar se é venda ou orçamento
                            const tipoOperacao = document.getElementById('radioOrcamento').checked ? 'orcamento' : 'venda';
                            
                            if (tipoOperacao === 'venda') {
                                // Para vendas, verificar se NFe foi emitida com sucesso
                                if (data.sucessoNfe) {
                                    // NFe emitida com sucesso
                                    const alertDiv = document.createElement('div');
                                    alertDiv.className = 'alert alert-success';
                                    alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; left:50%; transform:translateX(-50%);';
                                    alertDiv.textContent = 'Venda finalizada e NFe emitida com sucesso!';
                                    document.body.insertAdjacentHTML('afterbegin', alertDiv.outerHTML);
                                    
                                    setTimeout(function() {
                                        const alertElement = document.querySelector('.alert-success[style*="position:fixed"]');
                                        if (alertElement) {
                                            alertElement.remove();
                                        }
                                    }, 3000);
                                    
                                    // Download automático do PDF da NFe
                                    if (data.pdf_url) {
                                        setTimeout(function() {
                                            fetch(data.pdf_url)
                                                .then(response => {
                                                    if (response.ok) {
                                                        return response.blob();
                                                    } else {
                                                        throw new Error('PDF da NFe não encontrado');
                                                    }
                                                })
                                                .then(blob => {
                                                    const url = window.URL.createObjectURL(blob);
                                                    const a = document.createElement('a');
                                                    a.style.display = 'none';
                                                    a.href = url;
                                                    a.download = `nfe_${vendaId}.pdf`;
                                                    document.body.appendChild(a);
                                                    a.click();
                                                    window.URL.revokeObjectURL(url);
                                                    document.body.removeChild(a);
                                                })
                                                .catch(error => {
                                                    console.error('Erro ao baixar PDF da NFe:', error);
                                                });
                                        }, 1000);
                                    }
                                    
                                    // Perguntar se quer enviar NFe por email
                                    setTimeout(function() {
                                        const enviarEmail = confirm('Deseja enviar a NFe por email?');
                                        if (enviarEmail) {
                                            const emailPara = prompt('Digite o email do destinatário:', selectedClientEmail || '');
                                            if (emailPara) {
                                                fetch(`/vendas/${vendaId}/enviar-nfe-email`, {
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
                                                        alert('NFe enviada por email com sucesso!');
                                                    } else {
                                                        alert('Erro ao enviar NFe por email: ' + (data.message || 'Erro desconhecido'));
                                                    }
                                                })
                                                .catch(error => {
                                                    console.error('Erro ao enviar NFe por email:', error);
                                                    alert('Erro ao enviar NFe por email. Tente novamente.');
                                                });
                                            }
                                        }
                                    }, 2000);
                                } else {
                                    // NFe não foi emitida (usuário escolheu não emitir ou houve erro)
                                    const alertDiv = document.createElement('div');
                                    alertDiv.className = 'alert alert-info';
                                    alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; left:50%; transform:translateX(-50%);';
                                    alertDiv.textContent = 'Venda finalizada com sucesso!';
                                    document.body.insertAdjacentHTML('afterbegin', alertDiv.outerHTML);
                                    
                                    setTimeout(function() {
                                        const alertElement = document.querySelector('.alert-info[style*="position:fixed"]');
                                        if (alertElement) {
                                            alertElement.remove();
                                        }
                                    }, 3000);
                                }
                            } else {
                                // Orçamento
                                const alertDiv = document.createElement('div');
                                alertDiv.className = 'alert alert-success';
                                alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; left:50%; transform:translateX(-50%);';
                                alertDiv.textContent = 'Orçamento gerado com sucesso!';
                                document.body.insertAdjacentHTML('afterbegin', alertDiv.outerHTML);
                                
                                setTimeout(function() {
                                    const alertElement = document.querySelector('.alert-success[style*="position:fixed"]');
                                    if (alertElement) {
                                        alertElement.remove();
                                    }
                                }, 3000);
                            }
                            
                            // Limpar formulário após sucesso
                            limparFormulario();
                        } else {
                            // Erro
                            const alertDiv = document.createElement('div');
                            alertDiv.className = 'alert alert-danger';
                            alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; left:50%; transform:translateX(-50%);';
                            alertDiv.textContent = data.message || 'Erro ao processar venda/orçamento';
                            document.body.insertAdjacentHTML('afterbegin', alertDiv.outerHTML);
                            
                            setTimeout(function() {
                                const alertElement = document.querySelector('.alert-danger[style*="position:fixed"]');
                                if (alertElement) {
                                    alertElement.remove();
                                }
                            }, 5000);
                        }
                    })
                    .catch(error => {
                        console.error('Erro:', error);
                        const alertDiv = document.createElement('div');
                        alertDiv.className = 'alert alert-danger';
                        alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; left:50%; transform:translateX(-50%);';
                        alertDiv.textContent = 'Erro ao processar venda/orçamento. Tente novamente.';
                        document.body.insertAdjacentHTML('afterbegin', alertDiv.outerHTML);
                        
                        setTimeout(function() {
                            const alertElement = document.querySelector('.alert-danger[style*="position:fixed"]');
                            if (alertElement) {
                                alertElement.remove();
                            }
                        }, 5000);
                    });
                }

                // Tipo de Operação
                const radioVenda = document.getElementById('radioVenda');
                const radioOrcamento = document.getElementById('radioOrcamento');

                function atualizarTextoBotao() {
                    if (radioOrcamento.checked) {
                        btnFinalizar.textContent = 'Finalizar Orçamento';
                    } else {
                        btnFinalizar.textContent = 'Finalizar Venda';
                    }
                }

                radioVenda.addEventListener('change', atualizarTextoBotao);
                radioOrcamento.addEventListener('change', atualizarTextoBotao);

                // Inicializar texto do botão
                atualizarTextoBotao();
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
                setTimeout(function() {
                    const successAlert = document.getElementById('successAlert');
                    if (successAlert) {
                        successAlert.remove();
                    }
                }, 3000);
            </script>
        @endif
    </div>
@endsection 