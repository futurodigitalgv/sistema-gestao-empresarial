@extends('layouts.painel')

@section('content')
    <div class="p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">Nova Devolução</h2>
            <a href="{{ route('devolucoes.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
        </div>

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('devolucoes.store') }}" method="POST" id="formDevolucao">
            @csrf
            <div class="row">
                <!-- Informações Gerais -->
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Informações Gerais</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="searchVenda" class="form-label">Buscar Venda por NFe <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <input type="text" id="searchVenda" class="form-control" 
                                           placeholder="Digite o número da NFe, ID da venda ou nome do cliente...">
                                    <button class="btn btn-outline-secondary" type="button" id="btnBuscarVenda">
                                        <i class="fas fa-search"></i> Buscar
                                    </button>
                                </div>
                                <div id="vendaSearchResults" class="list-group mt-2" style="max-height: 200px; overflow-y: auto;"></div>
                                <input type="hidden" id="venda_id" name="venda_id" required>
                                @error('venda_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3" id="vendaInfo" style="display: none;">
                                <div class="card">
                                    <div class="card-body">
                                        <h6 class="card-title">Informações da Venda</h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <p><strong>NFe:</strong> <span id="nfe_chave"></span></p>
                                                <p><strong>Cliente:</strong> <span id="cliente_nome_display"></span></p>
                                            </div>
                                            <div class="col-md-6">
                                                <p><strong>Data:</strong> <span id="data_venda"></span></p>
                                                <p><strong>Valor:</strong> <span id="valor_venda"></span></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="cliente_id" class="form-label">Cliente</label>
                                <input type="text" id="cliente_nome" class="form-control" readonly>
                                <input type="hidden" id="cliente_id" name="cliente_id">
                            </div>

                            <div class="mb-3">
                                <label for="data_devolucao" class="form-label">Data da Devolução <span class="text-danger">*</span></label>
                                <input type="date" id="data_devolucao" name="data_devolucao" 
                                       class="form-control" value="{{ date('Y-m-d') }}" required>
                                @error('data_devolucao')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="tipo" class="form-label">Tipo <span class="text-danger">*</span></label>
                                <select id="tipo" name="tipo" class="form-select" required>
                                    <option value="">Selecione o tipo</option>
                                    <option value="devolucao">Devolução</option>
                                    <option value="troca">Troca</option>
                                    <option value="estorno">Estorno</option>
                                </select>
                                @error('tipo')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="motivo" class="form-label">Motivo Geral <span class="text-danger">*</span></label>
                                <textarea id="motivo" name="motivo" class="form-control" rows="3" 
                                          placeholder="Descreva o motivo geral da devolução..." required></textarea>
                                @error('motivo')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="observacoes" class="form-label">Observações</label>
                                <textarea id="observacoes" name="observacoes" class="form-control" rows="3" 
                                          placeholder="Observações adicionais..."></textarea>
                                @error('observacoes')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <div class="form-check">
                                    <input type="checkbox" id="gerar_nfe" name="gerar_nfe" class="form-check-input" value="1">
                                    <label for="gerar_nfe" class="form-check-label">
                                        Gerar NFe de Devolução
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Itens da Devolução -->
                <div class="col-md-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">Itens da Devolução</h5>
                        </div>
                        <div class="card-body">
                            <div id="itens_container">
                                <p class="text-muted">Selecione uma venda para carregar os itens disponíveis.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Salvar Devolução
                </button>
            </div>
        </form>
    </div>

    @section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchVendaInput = document.getElementById('searchVenda');
            const btnBuscarVenda = document.getElementById('btnBuscarVenda');
            const vendaSearchResults = document.getElementById('vendaSearchResults');
            const vendaIdInput = document.getElementById('venda_id');
            const vendaInfo = document.getElementById('vendaInfo');
            const clienteNome = document.getElementById('cliente_nome');
            const clienteId = document.getElementById('cliente_id');
            const itensContainer = document.getElementById('itens_container');

            // Função debounce para busca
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

            // Busca de vendas por NFe
            searchVendaInput.addEventListener('input', debounce(async function(e) {
                const query = e.target.value.trim();
                if (query.length < 3) {
                    vendaSearchResults.innerHTML = '';
                    return;
                }

                try {
                    const response = await fetch(`/devolucoes/search-vendas?query=${query}`);
                    const vendas = await response.json();

                    vendaSearchResults.innerHTML = '';
                    if (vendas.length > 0) {
                        vendas.forEach(venda => {
                            const item = document.createElement('a');
                            item.href = '#';
                            item.classList.add('list-group-item', 'list-group-item-action');
                            item.textContent = venda.text;
                            item.dataset.venda = JSON.stringify(venda);
                            item.addEventListener('click', function(e) {
                                e.preventDefault();
                                const vendaData = JSON.parse(this.dataset.venda);
                                selecionarVenda(vendaData);
                                vendaSearchResults.innerHTML = '';
                                searchVendaInput.value = '';
                            });
                            vendaSearchResults.appendChild(item);
                        });
                    } else {
                        vendaSearchResults.innerHTML = '<div class="list-group-item">Nenhuma venda encontrada.</div>';
                    }
                } catch (error) {
                    console.error('Erro ao buscar vendas:', error);
                    vendaSearchResults.innerHTML = '<div class="list-group-item text-danger">Erro ao buscar vendas.</div>';
                }
            }, 300));

            // Busca manual com botão
            btnBuscarVenda.addEventListener('click', function() {
                const query = searchVendaInput.value.trim();
                if (query.length >= 3) {
                    const event = new Event('input', { bubbles: true });
                    searchVendaInput.dispatchEvent(event);
                }
            });

            function selecionarVenda(vendaData) {
                vendaIdInput.value = vendaData.id;
                
                // Atualizar informações da venda
                document.getElementById('nfe_chave').textContent = vendaData.nfe_chave;
                document.getElementById('cliente_nome_display').textContent = vendaData.cliente_nome;
                document.getElementById('data_venda').textContent = vendaData.data_venda;
                document.getElementById('valor_venda').textContent = `R$ ${parseFloat(vendaData.valor_total).toFixed(2).replace('.', ',')}`;
                
                // Mostrar informações da venda
                vendaInfo.style.display = 'block';
                
                // Atualizar informações do cliente
                clienteNome.value = vendaData.cliente_nome;
                clienteId.value = vendaData.cliente_id;

                // Carregar itens da venda
                carregarItensVenda(vendaData.id);
            }

            function carregarItensVenda(vendaId) {
                itensContainer.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin"></i> Carregando itens...</div>';

                fetch(`/devolucoes/venda/${vendaId}/itens`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.error) {
                            itensContainer.innerHTML = `<div class="alert alert-danger">${data.error}</div>`;
                            return;
                        }

                        renderizarItens(data.itens);
                    })
                    .catch(error => {
                        console.error('Erro ao carregar itens:', error);
                        itensContainer.innerHTML = '<div class="alert alert-danger">Erro ao carregar itens da venda.</div>';
                    });
            }

            function renderizarItens(itens) {
                if (itens.length === 0) {
                    itensContainer.innerHTML = '<div class="alert alert-warning">Nenhum item encontrado nesta venda.</div>';
                    return;
                }

                let html = '<div class="table-responsive"><table class="table table-sm">';
                html += '<thead><tr><th>Produto</th><th>Qtd. Vendida</th><th>Qtd. Devolver</th><th>Motivo</th></tr></thead><tbody>';

                itens.forEach((item, index) => {
                    html += `
                        <tr>
                            <td>
                                <strong>${item.produto_nome}</strong><br>
                                <small class="text-muted">R$ ${parseFloat(item.valor_unitario).toFixed(2).replace('.', ',')}</small>
                            </td>
                            <td>${item.quantidade}</td>
                            <td>
                                <input type="number" name="itens[${index}][quantidade]" 
                                       class="form-control form-control-sm" min="1" max="${item.quantidade}" 
                                       value="${item.quantidade}" style="width: 80px;">
                                <input type="hidden" name="itens[${index}][produto_id]" value="${item.produto_id}">
                                <input type="hidden" name="itens[${index}][venda_item_id]" value="${item.id}">
                            </td>
                            <td>
                                <textarea name="itens[${index}][motivo_item]" class="form-control form-control-sm" 
                                          rows="2" placeholder="Motivo da devolução..." required></textarea>
                            </td>
                        </tr>
                    `;
                });

                html += '</tbody></table></div>';
                itensContainer.innerHTML = html;
            }

            // Validação do formulário
            document.getElementById('formDevolucao').addEventListener('submit', function(e) {
                const vendaId = vendaIdInput.value;
                const tipo = document.getElementById('tipo').value;
                const motivo = document.getElementById('motivo').value;

                if (!vendaId) {
                    e.preventDefault();
                    alert('Selecione uma venda.');
                    return;
                }

                if (!tipo) {
                    e.preventDefault();
                    alert('Selecione o tipo de devolução.');
                    return;
                }

                if (!motivo.trim()) {
                    e.preventDefault();
                    alert('Preencha o motivo geral da devolução.');
                    return;
                }

                // Verificar se pelo menos um item foi selecionado
                const quantidades = document.querySelectorAll('input[name*="[quantidade]"]');
                let temItem = false;
                quantidades.forEach(qtd => {
                    if (parseInt(qtd.value) > 0) {
                        temItem = true;
                    }
                });

                if (!temItem) {
                    e.preventDefault();
                    alert('Selecione pelo menos um item para devolução.');
                    return;
                }
            });
        });
    </script>
    @endsection
@endsection 