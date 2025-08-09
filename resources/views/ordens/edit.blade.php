@extends('layouts.painel')

@section('content')
    <div class="p-4">
        <h2 class="mb-4">Editar Ordem de Serviço #{{ $ordemServico->id }}</h2>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('ordens.update', ['ordemServico' => $ordemServico->id]) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Dados do Cliente -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-primary text-white">
                    Dados do Cliente
                </div>
                <div class="card-body">
                    <div class="form-group mb-3">
                        <label for="searchCliente" class="form-label">Buscar Cliente</label>
                        <div class="input-group">
                            <input type="text" class="form-control" id="searchCliente" placeholder="Digite o nome do cliente..." value="{{ $ordemServico->cliente->nome ?? '' }}">
                            <button class="btn btn-outline-secondary" type="button" id="btnCadastrarCliente">
                                <i class="fas fa-user-plus"></i> Cadastrar
                            </button>
                        </div>
                        <div id="clientSearchResults" class="list-group mt-2"></div>
                        <input type="hidden" id="clienteId" name="cliente_id" value="{{ $ordemServico->cliente_id }}">
                        <span id="clienteSelecionado" class="mt-2 d-block">Cliente Selecionado: {{ $ordemServico->cliente->nome ?? '' }}</span>
                        @error('cliente_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Detalhes da Ordem de Serviço -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-primary text-white">
                    Detalhes da Ordem de Serviço
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="descricao_servico" class="form-label">Descrição do Serviço</label>
                        <textarea class="form-control" id="descricao_servico" name="descricao_servico" rows="5" required>{{ old('descricao_servico', $ordemServico->descricao_servico) }}</textarea>
                        @error('descricao_servico')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="orcamento" class="form-label">Orçamento (R$)</label>
                            <input type="number" step="0.01" class="form-control" id="orcamento" name="orcamento" value="{{ old('orcamento', $ordemServico->orcamento) }}" required>
                            @error('orcamento')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="custos" class="form-label">Custos (R$)</label>
                            <input type="number" step="0.01" class="form-control" id="custos" name="custos" value="{{ old('custos', $ordemServico->custos) }}">
                            @error('custos')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status da OS</label>
                            <select class="form-control" id="status" name="status">
                                <option value="pendente" {{ old('status', $ordemServico->status) == 'pendente' ? 'selected' : '' }}>Pendente</option>
                                <option value="concluido" {{ old('status', $ordemServico->status) == 'concluido' ? 'selected' : '' }}>Concluído</option>
                                <option value="reprovado" {{ old('status', $ordemServico->status) == 'reprovado' ? 'selected' : '' }}>Reprovado</option>
                            </select>
                            @error('status')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="aprovado_reprovado" class="form-label">Status do Orçamento</label>
                            <select class="form-control" id="aprovado_reprovado" name="aprovado_reprovado">
                                <option value="pendente" {{ old('aprovado_reprovado', $ordemServico->aprovado_reprovado) == 'pendente' ? 'selected' : '' }}>Pendente</option>
                                <option value="aprovado" {{ old('aprovado_reprovado', $ordemServico->aprovado_reprovado) == 'aprovado' ? 'selected' : '' }}>Aprovado</option>
                                <option value="reprovado" {{ old('aprovado_reprovado', $ordemServico->aprovado_reprovado) == 'reprovado' ? 'selected' : '' }}>Reprovado</option>
                            </select>
                            @error('aprovado_reprovado')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="ciente_assinatura_cliente" name="ciente_assinatura_cliente" value="1" {{ old('ciente_assinatura_cliente', $ordemServico->ciente_assinatura_cliente) ? 'checked' : '' }}>
                        <label class="form-check-label" for="ciente_assinatura_cliente">Cliente ciente e de acordo</label>
                        @error('ciente_assinatura_cliente')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="data_assinatura" class="form-label">Data da Assinatura</label>
                            <input type="date" class="form-control" id="data_assinatura" name="data_assinatura" value="{{ old('data_assinatura', $ordemServico->data_assinatura) }}">
                            @error('data_assinatura')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="hora_assinatura" class="form-label">Hora da Assinatura</label>
                            <input type="time" class="form-control" id="hora_assinatura" name="hora_assinatura" value="{{ old('hora_assinatura', $ordemServico->hora_assinatura) }}">
                            @error('hora_assinatura')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg">Atualizar Ordem de Serviço</button>
            <a href="{{ route('ordens.index') }}" class="btn btn-secondary btn-lg">Cancelar</a>
        </form>
    </div>

    <!-- Modal de Cadastro de Cliente (copiado de vendas/create.blade.php) -->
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

    <!-- JavaScript para a lógica de busca e cadastro de cliente -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchClienteInput = document.getElementById('searchCliente');
            const clientSearchResults = document.getElementById('clientSearchResults');
            const clienteIdInput = document.getElementById('clienteId');
            const clienteSelecionadoSpan = document.getElementById('clienteSelecionado');
            const btnCadastrarCliente = document.getElementById('btnCadastrarCliente');
            const clienteModal = new bootstrap.Modal(document.getElementById('clienteModal'));
            const formCliente = document.getElementById('formCliente');

            // Pre-fill cliente if editing an existing order
            if (clienteIdInput.value) {
                clienteSelecionadoSpan.textContent = `Cliente Selecionado: ${searchClienteInput.value}`;
            }

            searchClienteInput.addEventListener('keyup', function() {
                const query = this.value;
                if (query.length > 2) {
                    fetch(`/clientes/search?query=${query}`)
                        .then(response => response.json())
                        .then(data => {
                            clientSearchResults.innerHTML = '';
                            if (data.length > 0) {
                                data.forEach(cliente => {
                                    const item = document.createElement('a');
                                    item.href = '#';
                                    item.classList.add('list-group-item', 'list-group-item-action');
                                    item.textContent = cliente.nome + (cliente.cpf_cnpj ? ` (${cliente.cpf_cnpj})` : '');
                                    item.addEventListener('click', function(e) {
                                        e.preventDefault();
                                        clienteIdInput.value = cliente.id;
                                        clienteSelecionadoSpan.textContent = `Cliente Selecionado: ${cliente.nome}`;
                                        searchClienteInput.value = cliente.nome; // Set the search input to the selected client name
                                        clientSearchResults.innerHTML = ''; // Clear search results
                                    });
                                    clientSearchResults.appendChild(item);
                                });
                            } else {
                                clientSearchResults.innerHTML = '<div class="list-group-item">Nenhum cliente encontrado.</div>';
                            }
                        });
                } else {
                    clientSearchResults.innerHTML = '';
                }
            });

            btnCadastrarCliente.addEventListener('click', function() {
                formCliente.reset();
                clienteModal.show();
            });

            formCliente.addEventListener('submit', function(e) {
                e.preventDefault();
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
                };

                fetch('/clientes', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(clienteData)
                })
                .then(response => response.json())
                .then(data => {
                    if (data.id) {
                        alert('Cliente cadastrado com sucesso!');
                        clienteIdInput.value = data.id;
                        clienteSelecionadoSpan.textContent = `Cliente Selecionado: ${data.nome}`;
                        searchClienteInput.value = data.nome; // Set the search input to the new client name
                        clienteModal.hide();
                    } else {
                        alert('Erro ao cadastrar cliente: ' + (data.message || 'Erro desconhecido.'));
                    }
                })
                .catch(error => {
                    console.error('Erro:', error);
                    alert('Erro ao cadastrar cliente.');
                });
            });
        });
    </script>
@endsection 