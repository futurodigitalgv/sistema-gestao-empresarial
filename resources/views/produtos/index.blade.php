@extends('layouts.painel')

@section('content')
<div class="w-full mx-auto bg-white rounded-2xl shadow-2xl p-6">
    <h1 class="text-2xl font-bold mb-6 text-indigo-800">Produtos Cadastrados</h1>
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
    @endif
    
    <!-- Seção de Verificação de NFe -->
    <div class="mb-6 p-4 bg-blue-50 rounded-lg border border-blue-200">
        <h3 class="text-lg font-semibold text-blue-800 mb-3">Entrada de Produtos via NFe</h3>
        <div class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <label class="block text-sm font-semibold text-blue-700 mb-2">Chave da NFe</label>
                <input type="text" id="chave-nfe" placeholder="Digite a chave da NFe (44 dígitos)" class="w-full rounded-lg border-2 border-blue-300 px-4 py-2 focus:border-blue-600 focus:ring-blue-500" maxlength="44">
            </div>
            <div class="flex items-end">
                <button type="button" id="btn-consultar-nfe" class="px-6 py-2 bg-blue-600 text-white rounded font-bold hover:bg-blue-700 transition flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Consultar NFe
                </button>
            </div>
        </div>
    </div>
    
    <div class="mb-6 flex flex-col md:flex-row md:items-center gap-4">
        <input type="text" id="busca-produto" placeholder="Buscar produto por nome, código, código de barras, preço ou comissão..." class="w-full rounded-lg border-2 border-indigo-300 px-4 py-2 focus:border-indigo-600 focus:ring-indigo-500">
        <div class="flex gap-2">
            <button type="button" id="btn-imprimir-etiquetas" class="px-6 py-2 bg-green-600 text-white rounded font-bold hover:bg-green-700 transition flex items-center gap-2" disabled>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Imprimir Etiquetas
            </button>
            <a href="{{ route('produtos.create') }}" class="px-6 py-2 bg-indigo-600 text-white rounded font-bold hover:bg-indigo-700 transition flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Novo Produto
            </a>
        </div>
    </div>
    <div class="overflow-x-auto">
    <table class="min-w-full divide-y divide-indigo-200" id="tabela-produtos">
        <thead>
            <tr>
                <th class="px-2 py-1 text-center text-xs font-semibold text-indigo-700 w-10">
                    <input type="checkbox" id="selecionar-todos" class="rounded border-indigo-300 text-indigo-600 focus:ring-indigo-500">
                </th>
                <th class="px-2 py-1 text-left text-xs font-semibold text-indigo-700">Nome</th>
                <th class="px-2 py-1 text-left text-xs font-semibold text-indigo-700">Código</th>
                <th class="px-2 py-1 text-left text-xs font-semibold text-indigo-700">Código de Barras</th>
                <th class="px-2 py-1 text-left text-xs font-semibold text-indigo-700">Preço</th>
                <th class="px-2 py-1 text-left text-xs font-semibold text-indigo-700">% Comissão</th>
                <th class="px-2 py-1 text-left text-xs font-semibold text-indigo-700">Quantidade</th>
                <th class="px-2 py-1 text-center text-xs font-semibold text-indigo-700">Ações</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-indigo-100" id="produtos-lista">
            @foreach($produtos as $produto)
                <tr data-id="{{ $produto->id }}">
                    <td class="px-2 py-1 text-center text-xs">
                        <input type="checkbox" class="produto-checkbox rounded border-indigo-300 text-indigo-600 focus:ring-indigo-500" value="{{ $produto->id }}">
                    </td>
                    <td class="px-2 py-1 text-xs">{{ $produto->nome }}</td>
                    <td class="px-2 py-1 text-xs">{{ $produto->codigo }}</td>
                    <td class="px-2 py-1 text-xs">{{ $produto->codigo_barras }}</td>
                    <td class="px-2 py-1 text-xs">R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
                    <td class="px-2 py-1 text-xs">{{ $produto->comissao_percentual }}%</td>
                    <td class="px-2 py-1 text-xs">
                        <span class="quantidade-atual">{{ $produto->quantidade }}</span>
                        <button type="button" class="ml-2 text-blue-600 hover:text-blue-800 btn-adicionar-estoque" data-produto-id="{{ $produto->id }}" data-produto-nome="{{ $produto->nome }}" data-quantidade-atual="{{ $produto->quantidade }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                        </button>
                    </td>
                    <td class="px-2 py-1 text-center flex gap-2 justify-center">
                        <a href="{{ route('produtos.edit', $produto->id) }}" class="px-2 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition text-xs">Editar</a>
                        <a href="{{ route('produtos.etiqueta', $produto->id) }}" class="px-2 py-1 bg-green-500 text-white rounded hover:bg-green-600 transition text-xs">Etiqueta</a>
                        <button type="button" class="px-2 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition btn-excluir-produto text-xs">Excluir</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    </div>
</div>

<!-- Modal para Adicionar Estoque -->
<div class="modal fade" id="modalAdicionarEstoque" tabindex="-1" aria-labelledby="modalAdicionarEstoqueLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalAdicionarEstoqueLabel">Adicionar Estoque</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="formAdicionarEstoque">
                    <input type="hidden" id="produto-id-estoque" name="produto_id">
                    <div class="mb-3">
                        <label class="form-label">Produto</label>
                        <input type="text" id="produto-nome-estoque" class="form-control" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Estoque Atual</label>
                        <input type="number" id="estoque-atual" class="form-control" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="quantidade-entrada" class="form-label">Quantidade de Entrada</label>
                        <input type="number" id="quantidade-entrada" name="quantidade_entrada" class="form-control" min="1" required>
                        <small class="text-muted">Esta quantidade será somada ao estoque atual</small>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btn-confirmar-estoque">Confirmar Entrada</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Produtos da NFe -->
<div class="modal fade" id="modalProdutosNFe" tabindex="-1" aria-labelledby="modalProdutosNFeLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalProdutosNFeLabel">Produtos da NFe</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="loading-nfe" class="text-center d-none">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Carregando...</span>
                    </div>
                    <p class="mt-2">Consultando NFe...</p>
                </div>
                <div id="produtos-nfe-container">
                    <!-- Produtos da NFe serão carregados aqui -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                <button type="button" class="btn btn-success" id="btn-confirmar-entrada-nfe">Confirmar Entrada de Todos</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const busca = document.getElementById('busca-produto');
        const lista = document.getElementById('produtos-lista');
        const selecionarTodos = document.getElementById('selecionar-todos');
        const btnImprimirEtiquetas = document.getElementById('btn-imprimir-etiquetas');
        const btnConsultarNfe = document.getElementById('btn-consultar-nfe');
        const chaveNfe = document.getElementById('chave-nfe');
        const modalAdicionarEstoque = new bootstrap.Modal(document.getElementById('modalAdicionarEstoque'));
        const modalProdutosNFe = new bootstrap.Modal(document.getElementById('modalProdutosNFe'));

        // Função para atualizar o estado do botão de impressão
        function atualizarBotaoImpressao() {
            const checkboxes = document.querySelectorAll('.produto-checkbox:checked');
            btnImprimirEtiquetas.disabled = checkboxes.length === 0;
        }

        // Selecionar todos os produtos
        selecionarTodos.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.produto-checkbox');
            checkboxes.forEach(checkbox => checkbox.checked = this.checked);
            atualizarBotaoImpressao();
        });

        // Atualizar botão quando um checkbox é alterado
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('produto-checkbox')) {
                atualizarBotaoImpressao();
            }
        });

        // Imprimir etiquetas selecionadas
        btnImprimirEtiquetas.addEventListener('click', function() {
            const checkboxes = document.querySelectorAll('.produto-checkbox:checked');
            const ids = Array.from(checkboxes).map(cb => cb.value);
            
            if (ids.length > 0) {
                const url = '{{ route('imprimir.etiquetas-multiplas') }}?produtos=' + ids.join(',');
                window.open(url, '_blank');
            }
        });

        // Busca de produtos
        busca.addEventListener('input', function() {
            const termo = this.value.toLowerCase();
            const linhas = lista.querySelectorAll('tr');
            
            linhas.forEach(linha => {
                const texto = linha.textContent.toLowerCase();
                linha.style.display = texto.includes(termo) ? '' : 'none';
            });
        });

        // Botões de adicionar estoque
        document.addEventListener('click', function(e) {
            if (e.target.closest('.btn-adicionar-estoque')) {
                const btn = e.target.closest('.btn-adicionar-estoque');
                const produtoId = btn.dataset.produtoId;
                const produtoNome = btn.dataset.produtoNome;
                const quantidadeAtual = btn.dataset.quantidadeAtual;
                
                document.getElementById('produto-id-estoque').value = produtoId;
                document.getElementById('produto-nome-estoque').value = produtoNome;
                document.getElementById('estoque-atual').value = quantidadeAtual;
                document.getElementById('quantidade-entrada').value = '';
                
                modalAdicionarEstoque.show();
            }
        });

        // Confirmar entrada de estoque
        document.getElementById('btn-confirmar-estoque').addEventListener('click', function() {
            const formData = new FormData(document.getElementById('formAdicionarEstoque'));
            
            fetch('{{ route("produtos.adicionar-estoque") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    produto_id: formData.get('produto_id'),
                    quantidade_entrada: formData.get('quantidade_entrada')
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Atualizar a quantidade na tabela
                    const row = document.querySelector(`tr[data-id="${data.produto_id}"]`);
                    const quantidadeSpan = row.querySelector('.quantidade-atual');
                    quantidadeSpan.textContent = data.nova_quantidade;
                    
                    // Atualizar o data-quantidade-atual do botão
                    const btn = row.querySelector('.btn-adicionar-estoque');
                    btn.dataset.quantidadeAtual = data.nova_quantidade;
                    
                    modalAdicionarEstoque.hide();
                    
                    // Mostrar mensagem de sucesso
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'alert alert-success';
                    alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; left:50%; transform:translateX(-50%);';
                    alertDiv.textContent = `Estoque atualizado! Nova quantidade: ${data.nova_quantidade}`;
                    document.body.insertAdjacentHTML('afterbegin', alertDiv.outerHTML);
                    
                    setTimeout(() => {
                        const alertElement = document.querySelector('.alert-success[style*="position:fixed"]');
                        if (alertElement) {
                            alertElement.remove();
                        }
                    }, 3000);
                } else {
                    alert(data.message || 'Erro ao adicionar estoque');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                alert('Erro ao adicionar estoque');
            });
        });

        // Consultar NFe
        btnConsultarNfe.addEventListener('click', function() {
            const chave = chaveNfe.value.trim();
            
            if (chave.length !== 44) {
                alert('A chave da NFe deve ter exatamente 44 dígitos');
                return;
            }
            
            document.getElementById('loading-nfe').classList.remove('d-none');
            document.getElementById('produtos-nfe-container').innerHTML = '';
            modalProdutosNFe.show();
            
            fetch('{{ route("produtos.consultar-nfe") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ chave_nfe: chave })
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('loading-nfe').classList.add('d-none');
                
                if (data.success) {
                    renderizarProdutosNFe(data.produtos);
                } else {
                    document.getElementById('produtos-nfe-container').innerHTML = `
                        <div class="alert alert-danger">
                            ${data.message || 'Erro ao consultar NFe'}
                        </div>
                    `;
                }
            })
            .catch(error => {
                document.getElementById('loading-nfe').classList.add('d-none');
                document.getElementById('produtos-nfe-container').innerHTML = `
                    <div class="alert alert-danger">
                        Erro ao consultar NFe: ${error.message}
                    </div>
                `;
            });
        });

        // Renderizar produtos da NFe
        function renderizarProdutosNFe(produtos) {
            const container = document.getElementById('produtos-nfe-container');
            
            if (produtos.length === 0) {
                container.innerHTML = '<div class="alert alert-info">Nenhum produto encontrado na NFe</div>';
                return;
            }
            
            let html = `
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Produto</th>
                                <th>Quantidade</th>
                                <th>Preço Unit.</th>
                                <th>Total</th>
                                <th>Ação</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            produtos.forEach((produto, index) => {
                html += `
                    <tr>
                        <td>${produto.nome}</td>
                        <td>${produto.quantidade}</td>
                        <td>R$ ${parseFloat(produto.preco_unitario).toFixed(2)}</td>
                        <td>R$ ${(produto.quantidade * produto.preco_unitario).toFixed(2)}</td>
                        <td>
                            <button type="button" class="btn btn-sm btn-primary btn-entrar-produto" data-produto='${JSON.stringify(produto)}'>
                                Entrar Produto
                            </button>
                        </td>
                    </tr>
                `;
            });
            
            html += `
                        </tbody>
                    </table>
                </div>
            `;
            
            container.innerHTML = html;
        }

        // Entrar produto individual da NFe
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('btn-entrar-produto')) {
                const produto = JSON.parse(e.target.dataset.produto);
                
                fetch('{{ route("produtos.entrar-produto-nfe") }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ produto: produto })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Atualizar a tabela se o produto já existia
                        if (data.produto_existente) {
                            const row = document.querySelector(`tr[data-id="${data.produto_id}"]`);
                            if (row) {
                                const quantidadeSpan = row.querySelector('.quantidade-atual');
                                quantidadeSpan.textContent = data.nova_quantidade;
                                
                                const btn = row.querySelector('.btn-adicionar-estoque');
                                btn.dataset.quantidadeAtual = data.nova_quantidade;
                            }
                        } else {
                            // Recarregar a página se foi criado um novo produto
                            location.reload();
                        }
                        
                        e.target.textContent = 'Entrado ✓';
                        e.target.disabled = true;
                        e.target.classList.remove('btn-primary');
                        e.target.classList.add('btn-success');
                    } else {
                        alert(data.message || 'Erro ao entrar produto');
                    }
                })
                .catch(error => {
                    console.error('Erro:', error);
                    alert('Erro ao entrar produto');
                });
            }
        });

        // Confirmar entrada de todos os produtos da NFe
        document.getElementById('btn-confirmar-entrada-nfe').addEventListener('click', function() {
            const produtos = [];
            document.querySelectorAll('.btn-entrar-produto').forEach(btn => {
                if (!btn.disabled) {
                    produtos.push(JSON.parse(btn.dataset.produto));
                }
            });
            
            if (produtos.length === 0) {
                alert('Todos os produtos já foram processados');
                return;
            }
            
            fetch('{{ route("produtos.entrar-todos-produtos-nfe") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ produtos: produtos })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    modalProdutosNFe.hide();
                    location.reload(); // Recarregar para mostrar as mudanças
                } else {
                    alert(data.message || 'Erro ao processar produtos');
                }
            })
            .catch(error => {
                console.error('Erro:', error);
                alert('Erro ao processar produtos');
            });
        });

        // Excluir produto
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('btn-excluir-produto')) {
                if (confirm('Tem certeza que deseja excluir este produto?')) {
                    const row = e.target.closest('tr');
                    const produtoId = row.dataset.id;
                    
                    fetch(`/produtos/${produtoId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            row.remove();
                        } else {
                            alert(data.message || 'Erro ao excluir produto');
                        }
                    })
                    .catch(error => {
                        console.error('Erro:', error);
                        alert('Erro ao excluir produto');
                    });
                }
            }
        });
    });
</script>
@endsection 