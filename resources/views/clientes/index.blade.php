@extends('layouts.painel')

@section('content')
    <div class="p-4">
        <h2 class="mb-4">Gestão de Clientes</h2>

        <!-- Barra de Busca e Botão Cadastrar -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                Buscar Clientes
                <button class="btn btn-light btn-sm" id="btnCadastrarClienteModal" type="button" onclick="console.log('Botão clicado via onclick'); testarModal();">
                    <i class="fas fa-user-plus"></i> Novo Cliente
                </button>
            </div>
            <div class="card-body">
                <div class="input-group mb-3">
                    <input type="text" class="form-control" id="searchClienteModule" placeholder="Buscar por nome ou CPF/CNPJ...">
                    <button class="btn btn-outline-secondary" type="button" id="btnSearchAllClients">
                        <i class="fas fa-sync-alt"></i> Mostrar Todos
                    </button>
                </div>
            </div>
        </div>

        <!-- Tabela de Clientes -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">
                Lista de Clientes
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome</th>
                                <th>CPF/CNPJ</th>
                                <th>Email</th>
                                <th>Telefone</th>
                                <th>Cidade/UF</th>
                                <th>Ações</th>
                            </tr>
                        </thead>
                        <tbody id="clientesTableBody">
                            @foreach($clientes as $cliente)
                                <tr>
                                    <td>{{ $cliente->id }}</td>
                                    <td>{{ $cliente->nome }}</td>
                                    <td>{{ $cliente->cpf_cnpj }}</td>
                                    <td>{{ $cliente->email }}</td>
                                    <td>{{ $cliente->telefone }}</td>
                                    <td>{{ $cliente->cidade }}/{{ $cliente->estado }}</td>
                                    <td>
                                        <a href="{{ route('clientes.edit', $cliente->id) }}" class="btn btn-sm btn-warning me-1">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                        <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este cliente?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i> Apagar
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de Cadastro de Cliente (reutilizado da tela de vendas) -->
    <div class="modal fade" id="clienteModal" tabindex="-1" aria-labelledby="clienteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="clienteModalLabel">Cadastrar Novo Cliente</h5>
                    <button type="button" class="btn-close btn-close-white" onclick="fecharModal()" aria-label="Close"></button>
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
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Salvar Cliente</button>
                            <button type="button" class="btn btn-secondary" onclick="fecharModal()">Cancelar</button>
                        </div>
                    </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @section('scripts')
    <script>
        console.log('Script de clientes carregado - antes do DOMContentLoaded');
        
        // Função global para testar o modal
        function testarModal() {
            console.log('Função testarModal chamada');
            const modal = document.getElementById('clienteModal');
            console.log('Modal encontrado:', !!modal);
            
            if (modal) {
                console.log('Tentando abrir modal...');
                try {
                    if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                        const bsModal = new bootstrap.Modal(modal);
                        bsModal.show();
                        console.log('Modal aberto via Bootstrap');
                    } else if (typeof $ !== 'undefined' && $.fn.modal) {
                        $(modal).modal('show');
                        console.log('Modal aberto via jQuery');
                    } else {
                        console.log('Nenhum método de modal disponível');
                        alert('Modal não pode ser aberto - verifique console');
                    }
                } catch (error) {
                    console.error('Erro ao abrir modal:', error);
                    alert('Erro ao abrir modal: ' + error.message);
                }
            } else {
                console.error('Modal não encontrado');
                alert('Modal não encontrado');
            }
        }
        
        // Função global para fechar o modal
        function fecharModal() {
            console.log('Função fecharModal chamada');
            
            // Método 1: Tentar Bootstrap
            try {
                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    const modal = document.getElementById('clienteModal');
                    const bsModal = bootstrap.Modal.getInstance(modal);
                    if (bsModal) {
                        bsModal.hide();
                        console.log('Modal fechado via Bootstrap instance');
                    } else {
                        const newModal = new bootstrap.Modal(modal);
                        newModal.hide();
                        console.log('Modal fechado via nova instância Bootstrap');
                    }
                }
            } catch (error) {
                console.error('Erro no método Bootstrap:', error);
            }
            
            // Método 2: Tentar jQuery
            try {
                if (typeof $ !== 'undefined' && $.fn.modal) {
                    $('#clienteModal').modal('hide');
                    console.log('Modal fechado via jQuery');
                }
            } catch (error) {
                console.error('Erro no método jQuery:', error);
            }
            
            // Método 3: Limpeza manual forçada
            setTimeout(() => {
                console.log('Executando limpeza manual...');
                const modal = document.getElementById('clienteModal');
                const backdrops = document.querySelectorAll('.modal-backdrop');
                
                // Limpar modal
                if (modal) {
                    modal.classList.remove('show');
                    modal.style.display = 'none';
                    modal.setAttribute('aria-hidden', 'true');
                    modal.removeAttribute('aria-modal');
                    modal.removeAttribute('style');
                    console.log('Modal limpo manualmente');
                }
                
                // Remover todos os backdrops
                backdrops.forEach(backdrop => {
                    backdrop.remove();
                    console.log('Backdrop removido');
                });
                
                // Limpar body
                document.body.classList.remove('modal-open');
                document.body.style.paddingRight = '';
                document.body.style.overflow = '';
                console.log('Body limpo');
                
                // Forçar reflow
                document.body.offsetHeight;
            }, 100);
        }
        
        // Teste imediato para verificar se o script está sendo executado
        setTimeout(function() {
            console.log('Teste de timeout - script está funcionando');
            const btn = document.getElementById('btnCadastrarClienteModal');
            console.log('Botão encontrado:', !!btn);
            if (btn) {
                console.log('Botão HTML:', btn.outerHTML);
            }
        }, 1000);
        
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM carregado - iniciando script de clientes');
            
            const searchClienteModuleInput = document.getElementById('searchClienteModule');
            const btnSearchAllClients = document.getElementById('btnSearchAllClients');
            const clientesTableBody = document.getElementById('clientesTableBody');
            const btnCadastrarClienteModal = document.getElementById('btnCadastrarClienteModal');
            
            console.log('Elementos encontrados:', {
                searchClienteModuleInput: !!searchClienteModuleInput,
                btnSearchAllClients: !!btnSearchAllClients,
                clientesTableBody: !!clientesTableBody,
                btnCadastrarClienteModal: !!btnCadastrarClienteModal
            });
            
            // Inicializa o modal de cliente
            let clienteModal;
            try {
                clienteModal = new bootstrap.Modal(document.getElementById('clienteModal'));
                console.log('Modal inicializado com sucesso');
            } catch (error) {
                console.error('Erro ao inicializar modal:', error);
                // Fallback: tenta usar jQuery se disponível
                if (typeof $ !== 'undefined' && $.fn.modal) {
                    clienteModal = $('#clienteModal');
                    console.log('Usando jQuery modal como fallback');
                }
            }
            const formCliente = document.getElementById('formCliente');

            // Event listener para abrir o modal de cadastro
            btnCadastrarClienteModal.addEventListener('click', function() {
                console.log('Botão Novo Cliente clicado');
                formCliente.reset(); // Limpa o formulário ao abrir para um novo cadastro
                
                if (clienteModal && typeof clienteModal.show === 'function') {
                    clienteModal.show();
                    console.log('Modal aberto com sucesso');
                } else if (typeof $ !== 'undefined' && $.fn.modal) {
                    $('#clienteModal').modal('show');
                    console.log('Modal aberto via jQuery');
                } else {
                    console.error('Modal não pôde ser aberto');
                    alert('Erro ao abrir modal. Verifique o console.');
                }
            });

            // Função para renderizar clientes na tabela
            function renderizarClientes(clientes) {
                clientesTableBody.innerHTML = '';
                if (clientes.length === 0) {
                    clientesTableBody.innerHTML = '<tr><td colspan="7" class="text-center">Nenhum cliente encontrado.</td></tr>';
                    return;
                }
                clientes.forEach(cliente => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${cliente.id}</td>
                        <td>${cliente.nome}</td>
                        <td>${cliente.cpf_cnpj || 'N/A'}</td>
                        <td>${cliente.email || 'N/A'}</td>
                        <td>${cliente.telefone || 'N/A'}</td>
                        <td>${cliente.cidade || 'N/A'}/${cliente.estado || 'N/A'}</td>
                        <td>
                            <a href="/clientes/${cliente.id}/edit" class="btn btn-sm btn-warning me-1">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <form action="/clientes/${cliente.id}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este cliente?');">
                                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i> Apagar
                                </button>
                            </form>
                        </td>
                    `;
                    clientesTableBody.appendChild(row);
                });
            }

            // Lógica para busca de clientes no módulo
            searchClienteModuleInput.addEventListener('input', debounce(async (e) => {
                const query = e.target.value.trim();
                if (query.length < 3) {
                    // Se a query for muito curta, pode optar por limpar ou mostrar todos novamente
                    // Por enquanto, vamos manter o que já está na tela (todos os clientes)
                    return;
                }
                try {
                    const response = await fetch(`/clientes/search?query=${query}`);
                    const clientes = await response.json();
                    renderizarClientes(clientes);
                } catch (error) {
                    console.error('Erro ao buscar clientes no módulo:', error);
                    alert('Erro ao buscar clientes. Verifique o console.');
                }
            }, 300));

            // Botão para mostrar todos os clientes
            btnSearchAllClients.addEventListener('click', async function() {
                try {
                    const response = await fetch('/clientes'); // Rota index() do ClienteController
                    const clientes = await response.json();
                    renderizarClientes(clientes);
                } catch (error) {
                    console.error('Erro ao carregar todos os clientes:', error);
                    alert('Erro ao carregar todos os clientes. Verifique o console.');
                }
            });

            // Lógica para submissão do formulário de cadastro do modal (reutiliza o store do controller)
            formCliente.addEventListener('submit', async function(e) {
                e.preventDefault();

                const formData = new FormData(formCliente);
                const data = Object.fromEntries(formData.entries());
                // Adiciona o token CSRF
                data._token = '{{ csrf_token() }}';

                try {
                    const response = await fetch('/clientes', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify(data)
                    });

                    const result = await response.json();

                    if (response.ok) {
                        alert(result.message);
                        
                        // Fechar o modal de forma mais agressiva
                        console.log('Iniciando fechamento do modal...');
                        
                        // Método 1: Tentar Bootstrap
                        try {
                            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                                const modal = document.getElementById('clienteModal');
                                const bsModal = bootstrap.Modal.getInstance(modal);
                                if (bsModal) {
                                    bsModal.hide();
                                    console.log('Modal fechado via Bootstrap instance');
                                } else {
                                    const newModal = new bootstrap.Modal(modal);
                                    newModal.hide();
                                    console.log('Modal fechado via nova instância Bootstrap');
                                }
                            }
                        } catch (error) {
                            console.error('Erro no método Bootstrap:', error);
                        }
                        
                        // Método 2: Tentar jQuery
                        try {
                            if (typeof $ !== 'undefined' && $.fn.modal) {
                                $('#clienteModal').modal('hide');
                                console.log('Modal fechado via jQuery');
                            }
                        } catch (error) {
                            console.error('Erro no método jQuery:', error);
                        }
                        
                        // Método 3: Limpeza manual forçada
                        setTimeout(() => {
                            console.log('Executando limpeza manual...');
                            const modal = document.getElementById('clienteModal');
                            const backdrops = document.querySelectorAll('.modal-backdrop');
                            
                            // Limpar modal
                            if (modal) {
                                modal.classList.remove('show');
                                modal.style.display = 'none';
                                modal.setAttribute('aria-hidden', 'true');
                                modal.removeAttribute('aria-modal');
                                modal.removeAttribute('style');
                                console.log('Modal limpo manualmente');
                            }
                            
                            // Remover todos os backdrops
                            backdrops.forEach(backdrop => {
                                backdrop.remove();
                                console.log('Backdrop removido');
                            });
                            
                            // Limpar body
                            document.body.classList.remove('modal-open');
                            document.body.style.paddingRight = '';
                            document.body.style.overflow = '';
                            console.log('Body limpo');
                            
                            // Forçar reflow
                            document.body.offsetHeight;
                        }, 100);
                        
                        // Após cadastrar, recarrega a lista de clientes
                        setTimeout(async () => {
                            try {
                                const responseAll = await fetch('/clientes-json');
                                const clientesAll = await responseAll.json();
                                renderizarClientes(clientesAll);
                                console.log('Lista de clientes atualizada');
                            } catch (error) {
                                console.error('Erro ao atualizar lista:', error);
                            }
                        }, 200);
                    } else {
                        let errorMessage = 'Erro ao cadastrar cliente.';
                        if (result.errors) {
                            errorMessage += '\n';
                            for (const key in result.errors) {
                                errorMessage += `- ${result.errors[key].join(', ')}\n`;
                            }
                        } else if (result.message) {
                            errorMessage = result.message;
                        }
                        alert(errorMessage);
                    }
                } catch (error) {
                    console.error('Erro na requisição de cadastro de cliente:', error);
                    alert('Ocorreu um erro ao tentar cadastrar o cliente. Verifique o console para mais detalhes.');
                }
            });

            // Debounce function (se ainda não estiver definida)
            function debounce(func, delay) {
                let timeout;
                return function(...args) {
                    const context = this;
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(context, args), delay);
                };
            }
        });
    </script>
    @endsection
@endsection 