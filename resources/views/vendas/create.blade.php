@extends('layouts.painel')

@section('content')
    <div class="p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Painel de Vendas</h2>
            <a href="{{ route('vendas.lista') }}" class="btn btn-primary">
                <i class="fas fa-list me-1"></i>
                Relatório de Vendas
            </a>
        </div>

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
                        <option value="cartao_debito">Cartão de Débito</option>
                        <option value="cartao_credito">Cartão de Crédito</option>
                        <option value="boleto">Boleto</option>
                        <option value="pix">PIX</option>
                    </select>
                </div>

                <!-- Parcelas para Cartão de Crédito -->
                <div class="form-group mb-3" id="parcelasCartaoDiv" style="display: none;">
                    <label for="parcelasCartao" class="form-label">Parcelas (Cartão)</label>
                    <select class="form-control" id="parcelasCartao">
                        <option value="1">1x</option>
                        <option value="2">2x</option>
                        <option value="3">3x</option>
                        <option value="4">4x</option>
                        <option value="5">5x</option>
                        <option value="6">6x</option>
                    </select>
                </div>

                <!-- Parcelas para Boleto -->
                <div class="form-group mb-3" id="parcelasBoletoDiv" style="display: none;">
                    <label for="parcelasBoleto" class="form-label">Parcelas (Boleto)</label>
                    <select class="form-control" id="parcelasBoleto">
                        <option value="1">1x</option>
                        <option value="2">2x</option>
                        <option value="3">3x</option>
                        <option value="4">4x</option>
                        <option value="5">5x</option>
                        <option value="6">6x</option>
                    </select>
                </div>

                <!-- Juros para Boleto -->
                <div class="form-group mb-3" id="jurosBoletoDiv" style="display: none;">
                    <label for="jurosPercentualBoleto" class="form-label">Juros (%)</label>
                    <input type="number" step="0.01" class="form-control" id="jurosPercentualBoleto" value="10">
                </div>

                <!-- Melhor dia de vencimento para Boleto -->
                <div class="form-group mb-3" id="melhorDiaDiv" style="display: none;">
                    <label for="melhorDiaVencimento" class="form-label">Melhor dia de vencimento</label>
                    <input type="number" min="1" max="28" class="form-control" id="melhorDiaVencimento" value="7">
                </div>

                <!-- Campo de Troco para Pagamento em Dinheiro -->
                <div class="form-group mb-3" id="trocoDiv" style="display: none;">
                    <div class="row">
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

        <!-- Total -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Total da Venda/Orçamento</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-1"><strong>Subtotal:</strong> <span id="subtotalBase">R$ 0,00</span></p>
                        <p class="mb-1 text-danger"><strong>Desconto (%):</strong> <span id="descontoPercentualAplicado">R$ 0,00</span></p>
                        <p class="mb-1 text-danger"><strong>Desconto (R$):</strong> <span id="descontoValorAplicado">R$ 0,00</span></p>
                        <p class="mb-1 text-warning"><strong>Juros (%):</strong> <span id="jurosAplicado">R$ 0,00</span></p>
                    </div>
                    <div class="col-md-6">
                        <h3 class="text-success">Total Final: <span id="valorTotal">R$ 0,00</span></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botão Finalizar -->
        <div class="text-center">
            <button type="button" class="btn btn-success btn-lg" id="btnFinalizarOperacao">
                Finalizar Venda
            </button>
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
                                <input type="text" class="form-control" id="clienteNome" name="nome" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="clienteCpfCnpj" class="form-label">CPF/CNPJ</label>
                                    <input type="text" class="form-control" id="clienteCpfCnpj" name="cpf_cnpj">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="clienteEmail" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="clienteEmail" name="email">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="clienteTelefone" class="form-label">Telefone</label>
                                <input type="text" class="form-control" id="clienteTelefone" name="telefone">
                            </div>
                            <div class="mb-3">
                                <label for="clienteEndereco" class="form-label">Endereço</label>
                                <input type="text" class="form-control" id="clienteEndereco" name="endereco">
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="clienteNumero" class="form-label">Número</label>
                                    <input type="text" class="form-control" id="clienteNumero" name="numero">
                                </div>
                                <div class="col-md-8 mb-3">
                                    <label for="clienteComplemento" class="form-label">Complemento</label>
                                    <input type="text" class="form-control" id="clienteComplemento" name="complemento">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="clienteBairro" class="form-label">Bairro</label>
                                    <input type="text" class="form-control" id="clienteBairro" name="bairro">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="clienteCidade" class="form-label">Cidade</label>
                                    <input type="text" class="form-control" id="clienteCidade" name="cidade">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="clienteEstado" class="form-label">Estado</label>
                                    <input type="text" class="form-control" id="clienteEstado" name="estado">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="clienteCep" class="form-label">CEP</label>
                                    <input type="text" class="form-control" id="clienteCep" name="cep">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="clienteObservacoes" class="form-label">Observações</label>
                                <textarea class="form-control" id="clienteObservacoes" name="observacoes" rows="3"></textarea>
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

        <!-- Modal para envio por email -->
        <div class="modal fade" id="modalEnviarEmail" tabindex="-1" aria-labelledby="modalEnviarEmailLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header bg-success text-white">
                        <h5 class="modal-title" id="modalEnviarEmailLabel">Enviar por Email</h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <p>Deseja enviar o documento por email?</p>
                        <div class="form-group">
                            <label for="emailPara" class="form-label">Email para envio:</label>
                            <input type="email" class="form-control" id="emailPara" placeholder="Digite o email">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" id="btnCancelarEmail" data-bs-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn btn-success" id="btnConfirmarEnviarEmail">Enviar</button>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                console.log("Script de vendas carregado com sucesso!");

                // Variáveis globais
                let itemsCarrinho = [];
                let totalGeralBaseVenda = 0;
                let selectedClientEmail = null;
                let selectedClientId = null;
                let vendaId = null;
                let clienteModal;

                // Elementos DOM
                const carrinhoItems = document.getElementById('carrinhoItems');
                const valorTotalSpan = document.getElementById('valorTotal');
                const searchProdutoInput = document.getElementById('searchProduto');
                const searchResults = document.getElementById('searchResults');

                // Inicialização do Modal de Cliente
                const clienteModalElement = document.getElementById('clienteModal');
                if (clienteModalElement) {
                    try {
                        clienteModal = new bootstrap.Modal(clienteModalElement);
                        console.log("Modal de Cliente inicializado com sucesso!");
                    } catch (error) {
                        console.error("Erro ao inicializar o Modal de Cliente:", error);
                    }
                } else {
                    console.error("Elemento clienteModal não encontrado.");
                }

                // Event listener para o botão Cadastrar Cliente
                const btnCadastrarCliente = document.getElementById('btnCadastrarCliente');
                if (btnCadastrarCliente) {
                    btnCadastrarCliente.addEventListener('click', function() {
                        console.log("Botão Cadastrar Cliente clicado!");
                        const formCliente = document.getElementById('formCliente');
                        if (formCliente) {
                            formCliente.reset();
                        }
                        // Limpar o e-mail do cliente selecionado ao abrir o modal de cadastro
                        selectedClientEmail = null; 
                        if (clienteModal) {
                            clienteModal.show();
                        }
                    });
                } else {
                    console.error("Elemento btnCadastrarCliente não encontrado.");
                }

                // Event listener para o formulário de cliente
                const formCliente = document.getElementById('formCliente');
                if (formCliente) {
                    formCliente.addEventListener('submit', async function(e) {
                        e.preventDefault();
                        
                        const formData = new FormData(this);
                        const clienteData = {
                            nome: formData.get('nome'),
                            cpf_cnpj: formData.get('cpf_cnpj'),
                            email: formData.get('email'),
                            telefone: formData.get('telefone'),
                            endereco: formData.get('endereco'),
                            numero: formData.get('numero'),
                            complemento: formData.get('complemento'),
                            bairro: formData.get('bairro'),
                            cidade: formData.get('cidade'),
                            estado: formData.get('estado'),
                            cep: formData.get('cep'),
                            observacoes: formData.get('observacoes')
                        };

                        try {
                            const response = await fetch('/clientes', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify(clienteData)
                            });

                            const data = await response.json();

                            if (data.success) {
                                // Cliente criado com sucesso
                                alert('Cliente cadastrado com sucesso!');
                                
                                // Preencher automaticamente o campo de busca com o novo cliente
                                const searchClienteInput = document.getElementById('searchCliente');
                                if (searchClienteInput) {
                                    searchClienteInput.value = clienteData.nome;
                                    // Disparar evento de busca
                                    const event = new Event('input', { bubbles: true });
                                    searchClienteInput.dispatchEvent(event);
                                }
                                
                                // Fechar o modal
                                if (clienteModal) {
                                    clienteModal.hide();
                                }
                                
                                // Limpar o formulário
                                this.reset();
                            } else {
                                alert('Erro ao cadastrar cliente: ' + (data.message || 'Erro desconhecido'));
                            }
                        } catch (error) {
                            console.error('Erro ao cadastrar cliente:', error);
                            alert('Erro ao cadastrar cliente. Tente novamente.');
                        }
                    });
                }

                // Modal de NFe
                const modalEmitirNfe = new bootstrap.Modal(document.getElementById('modalEmitirNfe'));
                const btnSimEmitirNfe = document.getElementById('btnSimEmitirNfe');
                const btnNaoEmitirNfe = document.getElementById('btnNaoEmitirNfe');

                // Modal de Email
                const modalEnviarEmail = new bootstrap.Modal(document.getElementById('modalEnviarEmail'));
                const btnConfirmarEnviarEmail = document.getElementById('btnConfirmarEnviarEmail');
                const btnCancelarEmail = document.getElementById('btnCancelarEmail');
                const emailParaInput = document.getElementById('emailPara');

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

                // Busca de produtos
                searchProdutoInput.addEventListener('input', debounce(async function(e) {
                    const query = e.target.value.trim();
                    if (query.length < 3) {
                        searchResults.innerHTML = '';
                        return;
                    }

                    try {
                        const response = await fetch(`/produtos/search?q=${query}`);
                        const produtos = await response.json();

                        searchResults.innerHTML = '';
                        if (produtos.length > 0) {
                            produtos.forEach(produto => {
                                const item = document.createElement('a');
                                item.href = '#';
                                item.classList.add('list-group-item', 'list-group-item-action');
                                item.textContent = `${produto.nome} - R$ ${produto.preco}`;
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
                        }
                    } catch (error) {
                        console.error('Erro ao buscar produtos:', error);
                    }
                }, 300));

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
                                    selectedClientEmail = clienteSelecionadoData.email;
                                    clienteSelecionadoSpan.textContent = `Cliente Selecionado: ${clienteSelecionadoData.nome}`;
                                    clientSearchResults.innerHTML = '';
                                    searchClienteInput.value = '';
                                });
                                clientSearchResults.appendChild(item);
                            });
                        }
                    } catch (error) {
                        console.error('Erro ao buscar clientes:', error);
                    }
                }, 300));

                // Adicionar produto ao carrinho
                function adicionarProdutoAoCarrinho(produto) {
                    const itemExistente = itemsCarrinho.find(item => item.id === produto.id);
                    
                    if (itemExistente) {
                        itemExistente.quantidade += 1;
                        itemExistente.subtotal = itemExistente.quantidade * itemExistente.preco;
                    } else {
                        const preco = parseFloat(produto.preco) || 0;
                        itemsCarrinho.push({
                            id: produto.id,
                            nome: produto.nome,
                            preco: preco,
                            quantidade: 1,
                            subtotal: preco
                        });
                    }
                    
                    atualizarCarrinho();
                }

                // Atualizar carrinho
                function atualizarCarrinho() {
                    if (carrinhoItems) {
                        carrinhoItems.innerHTML = '';
                        totalGeralBaseVenda = 0;
                        
                        itemsCarrinho.forEach((item, index) => {
                            totalGeralBaseVenda += item.subtotal;
                            
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${item.nome}</td>
                                <td>
                                    <input type="number" min="1" value="${item.quantidade}" 
                                           onchange="atualizarQuantidade(${index}, this.value)" 
                                           style="width: 60px;">
                                </td>
                                <td>R$ ${(item.preco || 0).toFixed(2).replace('.', ',')}</td>
                                <td>R$ ${(item.subtotal || 0).toFixed(2).replace('.', ',')}</td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm" onclick="removerItem(${index})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            `;
                            carrinhoItems.appendChild(row);
                        });
                        
                        if (valorTotalSpan) {
                            // Chamar a função de recalcular total completo para aplicar descontos e juros
                            if (typeof recalcularTotalCompleto === 'function') {
                                recalcularTotalCompleto();
                            } else {
                                valorTotalSpan.textContent = `R$ ${(totalGeralBaseVenda || 0).toFixed(2).replace('.', ',')}`;
                            }
                        }
                    }
                }

                // Funções globais para o carrinho
                window.atualizarQuantidade = function(index, novaQuantidade) {
                    if (itemsCarrinho[index]) {
                        itemsCarrinho[index].quantidade = parseInt(novaQuantidade) || 1;
                        itemsCarrinho[index].subtotal = itemsCarrinho[index].quantidade * (itemsCarrinho[index].preco || 0);
                        atualizarCarrinho();
                    }
                };

                window.removerItem = function(index) {
                    itemsCarrinho.splice(index, 1);
                    atualizarCarrinho();
                };

                // Controle de parcelas por tipo de pagamento
                const tipoPagamentoSelect = document.getElementById('tipoPagamento');
                const parcelasCartaoDiv = document.getElementById('parcelasCartaoDiv');
                const parcelasBoletoDiv = document.getElementById('parcelasBoletoDiv');
                const jurosBoletoDiv = document.getElementById('jurosBoletoDiv');
                const melhorDiaDiv = document.getElementById('melhorDiaDiv');
                const trocoDiv = document.getElementById('trocoDiv');

                // Event listeners para campos de desconto
                const descontoValorInput = document.getElementById('descontoValor');
                const descontoPercentualInput = document.getElementById('descontoPercentual');

                // Função para recalcular total completo (descontos + juros)
                function recalcularTotalCompleto() {
                    const descontoValor = parseFloat(descontoValorInput.value) || 0;
                    const descontoPercentual = parseFloat(descontoPercentualInput.value) || 0;
                    const tipoPagamento = document.getElementById('tipoPagamento').value;
                    const jurosPercentual = parseFloat(document.getElementById('jurosPercentualBoleto').value) || 0;
                    
                    let totalComDesconto = totalGeralBaseVenda;
                    const subtotalBase = totalGeralBaseVenda;
                    
                    // Calcular desconto percentual
                    const valorDescontoPercentual = subtotalBase * (descontoPercentual / 100);
                    
                    // Aplicar desconto percentual primeiro
                    if (descontoPercentual > 0) {
                        totalComDesconto = totalComDesconto - valorDescontoPercentual;
                    }
                    
                    // Aplicar desconto em valor
                    if (descontoValor > 0) {
                        totalComDesconto = totalComDesconto - descontoValor;
                    }
                    
                    // Calcular juros se for boleto (sobre o valor após descontos)
                    let valorJuros = 0;
                    if (tipoPagamento === 'boleto' && jurosPercentual > 0) {
                        valorJuros = totalComDesconto * (jurosPercentual / 100);
                        totalComDesconto = totalComDesconto + valorJuros;
                    }
                    
                    // Garantir que o total não seja negativo
                    totalComDesconto = Math.max(0, totalComDesconto);
                    
                    // Atualizar elementos visuais
                    if (valorTotalSpan) {
                        valorTotalSpan.textContent = `R$ ${totalComDesconto.toFixed(2).replace('.', ',')}`;
                    }
                    
                    // Atualizar subtotal base
                    const subtotalBaseElement = document.getElementById('subtotalBase');
                    if (subtotalBaseElement) {
                        subtotalBaseElement.textContent = `R$ ${subtotalBase.toFixed(2).replace('.', ',')}`;
                    }
                    
                    // Atualizar desconto percentual aplicado
                    const descontoPercentualElement = document.getElementById('descontoPercentualAplicado');
                    if (descontoPercentualElement) {
                        descontoPercentualElement.textContent = `R$ ${valorDescontoPercentual.toFixed(2).replace('.', ',')}`;
                    }
                    
                    // Atualizar desconto em valor aplicado
                    const descontoValorElement = document.getElementById('descontoValorAplicado');
                    if (descontoValorElement) {
                        descontoValorElement.textContent = `R$ ${descontoValor.toFixed(2).replace('.', ',')}`;
                    }
                    
                    // Atualizar juros aplicado
                    const jurosElement = document.getElementById('jurosAplicado');
                    if (jurosElement) {
                        jurosElement.textContent = `R$ ${valorJuros.toFixed(2).replace('.', ',')}`;
                    }
                }

                // Adicionar event listeners para os campos de desconto e juros
                descontoValorInput.addEventListener('input', recalcularTotalCompleto);
                descontoPercentualInput.addEventListener('input', recalcularTotalCompleto);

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

                // Event listener para recalcular troco quando o total mudar
                function recalcularTotalCompletoComTroco() {
                    recalcularTotalCompleto();
                    calcularTroco();
                }

                // Atualizar event listeners para incluir cálculo de troco
                descontoValorInput.removeEventListener('input', recalcularTotalCompleto);
                descontoPercentualInput.removeEventListener('input', recalcularTotalCompleto);
                descontoValorInput.addEventListener('input', recalcularTotalCompletoComTroco);
                descontoPercentualInput.addEventListener('input', recalcularTotalCompletoComTroco);
                
                // Event listener para campo de juros
                const jurosPercentualInput = document.getElementById('jurosPercentualBoleto');
                jurosPercentualInput.addEventListener('input', recalcularTotalCompletoComTroco);

                tipoPagamentoSelect.addEventListener('change', function() {
                    const valor = this.value;
                    
                    // Esconder todos os campos
                    parcelasCartaoDiv.style.display = 'none';
                    parcelasBoletoDiv.style.display = 'none';
                    jurosBoletoDiv.style.display = 'none';
                    melhorDiaDiv.style.display = 'none';
                    trocoDiv.style.display = 'none'; // Esconder o campo de troco
                    
                    // Mostrar campos específicos
                    if (valor === 'cartao_credito') {
                        parcelasCartaoDiv.style.display = 'block';
                    } else if (valor === 'boleto') {
                        parcelasBoletoDiv.style.display = 'block';
                        jurosBoletoDiv.style.display = 'block';
                        melhorDiaDiv.style.display = 'block';
                    } else if (valor === 'dinheiro') { // Adicionar condição para dinheiro
                        trocoDiv.style.display = 'block';
                    }
                    
                    // Recalcular total quando mudar o tipo de pagamento
                    recalcularTotalCompletoComTroco();
                });

                // Finalizar Venda
                const btnFinalizar = document.getElementById('btnFinalizarOperacao');

                btnFinalizar.addEventListener('click', function(e) {
                    e.preventDefault();

                    if (itemsCarrinho.length === 0) {
                        alert('Adicione pelo menos um produto ao carrinho.');
                        return;
                    }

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
                });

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
                        console.log('DEBUG: Resposta completa do backend:', data);
                        
                        if (data.success && data.venda_id) {
                            vendaId = data.venda_id;
                            
                            // Verificar se é venda ou orçamento
                            const tipoOperacao = document.getElementById('radioOrcamento').checked ? 'orcamento' : 'venda';
                            
                            if (tipoOperacao === 'venda') {
                                // Para vendas, verificar se NFe foi emitida com sucesso
                                if (data.nfe_emitida_sucesso) {
                                    // NFe emitida com sucesso
                                    console.log('DEBUG: NFe emitida com sucesso', {
                                        nfe_emitida_sucesso: data.nfe_emitida_sucesso,
                                        venda_id: data.venda_id,
                                        microservico_nfe_base_url: data.microservico_nfe_base_url,
                                        debug_nfe_response: data.debug_nfe_response
                                    });
                                    
                                    const alertDiv = document.createElement('div');
                                    alertDiv.className = 'alert alert-success';
                                    alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; left:50%; transform:translateX(-50%);';
                                    alertDiv.textContent = 'Venda finalizada e NFe emitida com sucesso!';
                                    document.body.insertAdjacentHTML('afterbegin', alertDiv.outerHTML);
                                    
                                    // Abrir DANFE se disponível (NÃO abrir comprovante quando NFe é emitida)
                                    if (data.venda_id) {
                                        setTimeout(() => {
                                            const danfeUrl = `/vendas/${data.venda_id}/download-danfe`;
                                            console.log('DEBUG: Abrindo DANFE via backend:', danfeUrl);
                                            
                                            // Usar a rota do backend para download
                                            const link = document.createElement('a');
                                            link.href = danfeUrl;
                                            link.download = 'DANFE_' + data.venda_id + '.pdf';
                                            link.style.display = 'none';
                                            document.body.appendChild(link);
                                            link.click();
                                            document.body.removeChild(link);
                                            
                                            console.log('DEBUG: Download do DANFE iniciado via backend');
                                        }, 1000);
                                    } else {
                                        console.log('DEBUG: ID da venda não disponível', {
                                            venda_id: data.venda_id
                                        });
                                    }
                                    
                                    // Mostrar modal de email após 3 segundos
                                    setTimeout(() => {
                                        if (selectedClientEmail) {
                                            emailParaInput.value = selectedClientEmail;
                                        }
                                        modalEnviarEmail.show();
                                    }, 3000);
                                    
                                    setTimeout(function() {
                                        const alertElement = document.querySelector('.alert-success[style*="position:fixed"]');
                                        if (alertElement) {
                                            alertElement.remove();
                                        }
                                    }, 2000);
                                } else {
                                    // NFe não foi emitida (usuário escolheu não emitir ou houve erro)
                                    console.log('DEBUG: NFe NÃO emitida', {
                                        nfe_emitida_sucesso: data.nfe_emitida_sucesso,
                                        venda_id: data.venda_id
                                    });
                                    
                                    const alertDiv = document.createElement('div');
                                    alertDiv.className = 'alert alert-info';
                                    alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; left:50%; transform:translateX(-50%);';
                                    alertDiv.textContent = 'Venda finalizada com sucesso!';
                                    document.body.insertAdjacentHTML('afterbegin', alertDiv.outerHTML);
                                    
                                    // Gerar PDF do comprovante (SÓ quando NFe NÃO é emitida)
                                    setTimeout(() => {
                                        const comprovanteUrl = `/vendas/${data.venda_id}/comprovante-pdf`;
                                        console.log('DEBUG: Abrindo comprovante:', comprovanteUrl);
                                        window.open(comprovanteUrl, '_blank');
                                    }, 500);
                                    
                                    // Mostrar modal de email após 3 segundos
                                    setTimeout(() => {
                                        if (selectedClientEmail) {
                                            emailParaInput.value = selectedClientEmail;
                                        }
                                        modalEnviarEmail.show();
                                    }, 3000);
                                    
                                    setTimeout(function() {
                                        const alertElement = document.querySelector('.alert-info[style*="position:fixed"]');
                                        if (alertElement) {
                                            alertElement.remove();
                                        }
                                    }, 2000);
                                }
                            } else {
                                // Orçamento
                                const alertDiv = document.createElement('div');
                                alertDiv.className = 'alert alert-success';
                                alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; left:50%; transform:translateX(-50%);';
                                alertDiv.textContent = 'Orçamento gerado com sucesso!';
                                document.body.insertAdjacentHTML('afterbegin', alertDiv.outerHTML);
                                
                                // Gerar PDF do orçamento
                                setTimeout(() => {
                                    window.open(`/vendas/${data.venda_id}/orcamento-pdf`, '_blank');
                                }, 500);
                                
                                // Mostrar modal de email após 3 segundos
                                setTimeout(() => {
                                    if (selectedClientEmail) {
                                        emailParaInput.value = selectedClientEmail;
                                    }
                                    modalEnviarEmail.show();
                                }, 3000);
                                
                                setTimeout(function() {
                                    const alertElement = document.querySelector('.alert-success[style*="position:fixed"]');
                                    if (alertElement) {
                                        alertElement.remove();
                                    }
                                }, 2000);
                            }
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

                // Função para limpar formulário
                function limparFormulario() {
                    // Limpar cliente selecionado
                    selectedClientEmail = '';
                    selectedClientId = null;
                    if (clienteSelecionadoSpan) {
                        clienteSelecionadoSpan.textContent = '';
                    }
                    if (clienteIdInput) {
                        clienteIdInput.value = '';
                    }
                    
                    // Resetar variáveis
                    vendaId = null;
                    
                    // Limpar qualquer alerta de sucesso
                    const alerts = document.querySelectorAll('.alert-success');
                    alerts.forEach(alert => alert.remove());
                    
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
                    if (searchClienteInput) {
                        searchClienteInput.value = '';
                    }
                    
                    // Limpar resultados de busca de cliente
                    if (clientSearchResults) {
                        clientSearchResults.innerHTML = '';
                    }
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
                
                // Inicializar cálculo do total
                if (typeof recalcularTotalCompleto === 'function') {
                    recalcularTotalCompleto();
                }

                // Inicializar campos de pagamento baseado na opção selecionada por padrão
                const tipoPagamentoInicial = document.getElementById('tipoPagamento').value;
                if (tipoPagamentoInicial === 'dinheiro') {
                    document.getElementById('trocoDiv').style.display = 'block';
                }

                // Event listeners para o modal de email
                btnConfirmarEnviarEmail.addEventListener('click', function() {
                    const emailPara = emailParaInput.value.trim();
                    
                    if (!emailPara) {
                        alert('Por favor, digite um email válido.');
                        return;
                    }
                    
                    if (!vendaId) {
                        alert('Erro: ID da venda não encontrado.');
                        return;
                    }
                    
                    // Verificar se a venda tem NFe emitida
                    fetch(`/vendas/${vendaId}/dados`)
                        .then(response => response.json())
                        .then(vendaData => {
                            let urlEnvio;
                            if (vendaData && vendaData.tem_nfe) {
                                urlEnvio = `/vendas/${vendaId}/enviar-nfe-email`;
                            } else {
                                urlEnvio = `/vendas/${vendaId}/enviar-pdf-email`;
                            }
                            fetch(urlEnvio, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({
                                    email_para: emailPara
                                })
                            })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    alert('Documento enviado com sucesso por email!');
                                    modalEnviarEmail.hide();
                                    setTimeout(() => {
                                        window.location.reload();
                                    }, 1000);
                                } else {
                                    alert('Erro ao enviar email: ' + (data.message || 'Erro desconhecido'));
                                }
                            })
                            .catch(error => {
                                console.error('Erro ao enviar email:', error);
                                alert('Erro ao enviar email. Tente novamente.');
                            });
                        });
                });

                btnCancelarEmail.addEventListener('click', function() {
                    modalEnviarEmail.hide();
                    // Recarregar página após cancelar
                    setTimeout(() => {
                        window.location.reload();
                    }, 500);
                });
            });
        </script>

        @if(session('success'))
            <div class="alert alert-success" id="successAlert">
                {{ session('success') }}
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