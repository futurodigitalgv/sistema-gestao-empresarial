@extends('layouts.painel')
@section('content')
    <div class="container">
        <h1>Ordens de Serviço</h1>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('ordens.create') }}" class="btn btn-primary mb-3">Nova Ordem de Serviço</a>
        <button id="btnFiltrarAbertas" class="btn btn-outline-secondary mb-3 ms-2">Mostrar somente O.S. Abertas</button>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th></th>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Descrição do Serviço</th>
                    <th>Orçamento</th>
                    <th>Custos</th>
                                            <th>Status</th>
                        <th>Aprovação</th>
                        <th>NFe</th>
                        <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ordemServicos as $ordemServico)
                    <tr>
                        <td><input type="radio" name="ordemSelecionada" value="{{ $ordemServico->id }}"></td>
                        <td>{{ $ordemServico->id }}</td>
                        <td>{{ $ordemServico->cliente->nome }}</td>
                        <td>{{ $ordemServico->descricao_servico }}</td>
                        <td>R$ {{ number_format($ordemServico->orcamento, 2, ',', '.') }}</td>
                        <td>R$ {{ number_format($ordemServico->custos, 2, ',', '.') }}</td>
                        <td>{{ ucfirst($ordemServico->status) }}</td>
                        <td>{{ ucfirst($ordemServico->aprovado_reprovado) }}</td>
                        <td>
                            @if($ordemServico->nfe_emitida)
                                <span class="badge bg-success">Emitida</span>
                            @elseif($ordemServico->gerar_nfe)
                                <span class="badge bg-warning">Pendente</span>
                            @else
                                <span class="badge bg-secondary">Não solicitada</span>
                            @endif
                        </td>
                        <td>
                            <div>
                                <a href="{{ route('ordens.show', $ordemServico->id) }}" class="btn btn-info btn-sm">Ver</a>
                                <a href="{{ route('ordens.edit', $ordemServico->id) }}" class="btn btn-warning btn-sm">Editar</a>
                                <form action="{{ route('ordens.destroy', $ordemServico->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</button>
                                </form>
                                @if($ordemServico->status !== 'concluido')
                                    <a href="{{ route('ordens.imprimirOrcamento', $ordemServico->id) }}" class="btn btn-sm btn-secondary" target="_blank">Imprimir Orçamento</a>
                                @endif
                                @if($ordemServico->status === 'concluido')
                                    <a href="{{ route('documentos.servico.pdf', $ordemServico->id) }}" class="btn btn-sm btn-info" target="_blank">Imprimir OS</a>
                                @endif
                                <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#emailModal" data-id="{{ $ordemServico->id }}" data-email="{{ $ordemServico->cliente->email ?? '' }}">
                                    Enviar por E-mail
                                </button>
                                @if($ordemServico->aprovado_reprovado === 'pendente')
                                    <form action="{{ route('ordens.aprovar', $ordemServico->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">Aprovar</button>
                                    </form>
                                    <form action="{{ route('ordens.reprovar', $ordemServico->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm">Reprovar</button>
                                    </form>
                                @endif
                                @if($ordemServico->aprovado_reprovado === 'aprovado' && $ordemServico->status !== 'concluido')
                                    <form action="{{ route('ordens.concluir', $ordemServico->id) }}" method="POST" style="display:inline;" class="form-concluir">
                                        @csrf
                                        <button type="submit" class="btn btn-primary btn-sm btn-concluir" data-ordem-id="{{ $ordemServico->id }}">Concluir</button>
                                    </form>
                                @endif
                                @if($ordemServico->status === 'concluido' && !$ordemServico->nfe_emitida)
                                    <form action="{{ route('ordens.forcarGerarNFe', $ordemServico->id) }}" method="POST" style="display:inline;" class="form-forcar-nfe">
                                        @csrf
                                        <button type="submit" class="btn btn-warning btn-sm btn-forcar-nfe" data-ordem-id="{{ $ordemServico->id }}">
                                            <i class="fas fa-file-invoice"></i> 
                                            @if($ordemServico->gerar_nfe)
                                                Gerar NFe (Pendente)
                                            @else
                                                Gerar NFe
                                            @endif
                                        </button>
                                    </form>
                                @endif
                                @if($ordemServico->status === 'concluido')
                                    <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#pagamentoModal" data-ordem-id="{{ $ordemServico->id }}" data-valor="{{ $ordemServico->orcamento }}">
                                        <i class="fas fa-credit-card"></i> Pagamento
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Modal de Envio de E-mail -->
    <div class="modal fade" id="emailModal" tabindex="-1" aria-labelledby="emailModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="emailModalLabel">Enviar Orçamento por E-mail</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="emailForm" action="" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="emailDestinatario" class="form-label">E-mail do Destinatário</label>
                            <input type="email" class="form-control" id="emailDestinatario" name="email" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Enviar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal de Pagamento -->
    <div class="modal fade" id="pagamentoModal" tabindex="-1" aria-labelledby="pagamentoModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pagamentoModalLabel">Configurar Pagamento</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="pagamentoForm" action="" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tipoPagamento" class="form-label">Forma de Pagamento</label>
                                    <select class="form-control" id="tipoPagamento" name="tipo_pagamento" required>
                                        <option value="">Selecione...</option>
                                        <option value="dinheiro">Dinheiro</option>
                                        <option value="pix">PIX</option>
                                        <option value="cartao_credito">Cartão de Crédito</option>
                                        <option value="cartao_debito">Cartão de Débito</option>
                                        <option value="boleto">Boleto</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Valor Total</label>
                                    <div class="form-control-plaintext" id="valorTotalDisplay">R$ 0,00</div>
                                </div>
                            </div>
                        </div>

                        <!-- Opções específicas para Boleto -->
                        <div id="boletoOptions" style="display: none;">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="parcelasBoleto" class="form-label">Parcelas</label>
                                        <select class="form-control" id="parcelasBoleto" name="parcelas">
                                            @for($i = 1; $i <= 12; $i++)
                                                <option value="{{ $i }}">{{ $i }}x</option>
                                            @endfor
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="jurosPercentualBoleto" class="form-label">Juros (%)</label>
                                        <input type="number" step="0.01" class="form-control" id="jurosPercentualBoleto" name="juros_percentual" value="0">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="melhorDiaVencimento" class="form-label">Melhor dia de vencimento</label>
                                        <input type="number" min="1" max="28" class="form-control" id="melhorDiaVencimento" name="melhor_dia_vencimento" value="10">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Valor por Parcela</label>
                                        <div class="form-control-plaintext" id="valorParcelaDisplay">R$ 0,00</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="alert alert-info">
                                        <strong>Resumo do Boleto:</strong><br>
                                        Valor Inicial: <span id="valorInicialBoleto">R$ 0,00</span><br>
                                        Valor Total com Juros: <span id="valorTotalComJurosBoleto">R$ 0,00</span><br>
                                        Parcelas: <span id="parcelasDisplay">1x</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Confirmar Pagamento</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const btnFiltrarAbertas = document.getElementById('btnFiltrarAbertas');
            let filtrando = false;
            btnFiltrarAbertas.addEventListener('click', function() {
                filtrando = !filtrando;
                const linhas = document.querySelectorAll('table tbody tr');
                linhas.forEach(function(tr) {
                    const status = tr.querySelector('td:nth-child(7)');
                    if (filtrando) {
                        if (status && status.textContent.trim().toLowerCase() === 'concluido') {
                            tr.style.display = 'none';
                        } else {
                            tr.style.display = '';
                        }
                    } else {
                        tr.style.display = '';
                    }
                });
                btnFiltrarAbertas.textContent = filtrando ? 'Mostrar todas as O.S.' : 'Mostrar somente O.S. Abertas';
            });

            // Modal de Pagamento
            const pagamentoModal = document.getElementById('pagamentoModal');
            const pagamentoForm = document.getElementById('pagamentoForm');
            const tipoPagamento = document.getElementById('tipoPagamento');
            const boletoOptions = document.getElementById('boletoOptions');
            const parcelasBoleto = document.getElementById('parcelasBoleto');
            const jurosPercentualBoleto = document.getElementById('jurosPercentualBoleto');
            const valorTotalDisplay = document.getElementById('valorTotalDisplay');
            const valorInicialBoleto = document.getElementById('valorInicialBoleto');
            const valorTotalComJurosBoleto = document.getElementById('valorTotalComJurosBoleto');
            const valorParcelaDisplay = document.getElementById('valorParcelaDisplay');
            const parcelasDisplay = document.getElementById('parcelasDisplay');

            let valorBase = 0;

            // Quando o modal de pagamento é aberto
            pagamentoModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const ordemId = button.getAttribute('data-ordem-id');
                const valor = parseFloat(button.getAttribute('data-valor'));
                
                valorBase = valor;
                valorTotalDisplay.textContent = `R$ ${valor.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                valorInicialBoleto.textContent = `R$ ${valor.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                
                // Configurar o formulário
                pagamentoForm.action = `/ordens/${ordemId}/pagamento`;
                
                // Resetar campos
                tipoPagamento.value = '';
                boletoOptions.style.display = 'none';
                calcularBoleto();
            });

            // Event listener para tipo de pagamento
            tipoPagamento.addEventListener('change', function() {
                if (this.value === 'boleto') {
                    boletoOptions.style.display = 'block';
                    calcularBoleto();
                } else {
                    boletoOptions.style.display = 'none';
                    valorTotalDisplay.textContent = `R$ ${valorBase.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                }
            });

            // Event listeners para campos de boleto
            parcelasBoleto.addEventListener('change', calcularBoleto);
            jurosPercentualBoleto.addEventListener('input', calcularBoleto);

            function calcularBoleto() {
                const numParcelas = parseInt(parcelasBoleto.value) || 1;
                const juros = parseFloat(jurosPercentualBoleto.value) || 0;
                
                const valorComJuros = valorBase * (1 + (juros / 100));
                const valorParcela = valorComJuros / numParcelas;
                
                valorInicialBoleto.textContent = `R$ ${valorBase.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                valorTotalComJurosBoleto.textContent = `R$ ${valorComJuros.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                valorParcelaDisplay.textContent = `R$ ${valorParcela.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                parcelasDisplay.textContent = `${numParcelas}x`;
                
                if (tipoPagamento.value === 'boleto') {
                    valorTotalDisplay.textContent = `R$ ${valorComJuros.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                }
            }
        });
    </script>
@endsection

@section('scripts')
<script>
    // Garantir que o script seja executado
    console.log('=== SCRIPT NFE CARREGADO ===');
    
    // Função para inicializar quando DOM estiver pronto
    function inicializarNFe() {
        console.log('DOM carregado, inicializando scripts NFe...');
        console.log('DOM carregado, inicializando scripts NFe...');
        var emailModal = document.getElementById('emailModal');
        if (emailModal) {
            emailModal.addEventListener('show.bs.modal', function (event) {
                var button = event.relatedTarget;
                var osId = button.getAttribute('data-id');
                var email = button.getAttribute('data-email');
                
                var form = emailModal.querySelector('#emailForm');
                var actionUrl = "{{ url('ordens') }}/" + osId + "/enviar-email";
                form.setAttribute('action', actionUrl);
                
                var emailInput = emailModal.querySelector('#emailDestinatario');
                emailInput.value = email;
            });
        }

        // Lógica para a busca na tabela
        const searchInput = document.getElementById('searchInput');
        const tableRows = document.querySelectorAll('tbody tr');

        if (searchInput) {
            searchInput.addEventListener('keyup', function(event) {
                const searchTerm = event.target.value.toLowerCase();
                tableRows.forEach(row => {
                    const rowData = row.textContent.toLowerCase();
                    if (rowData.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }

        // Interceptar envio do formulário de conclusão
        const formsConcluir = document.querySelectorAll('.form-concluir');
        console.log('Formulários de conclusão encontrados:', formsConcluir.length);
        
        formsConcluir.forEach(function(form) {
            console.log('Formulário encontrado:', form.action);
            
            form.addEventListener('submit', function(e) {
                console.log('Formulário submetido!');
                e.preventDefault();
                
                // Verificar se o formulário já foi processado
                if (form.dataset.processing === 'true') {
                    console.log('Formulário já está sendo processado, ignorando...');
                    return;
                }
                
                // Marcar formulário como processando
                form.dataset.processing = 'true';
                
                const button = form.querySelector('.btn-concluir');
                const ordemId = button.getAttribute('data-ordem-id');
                
                console.log('Ordem ID:', ordemId);
                
                // Desabilitar botão para evitar múltiplos cliques
                button.disabled = true;
                button.textContent = 'Processando...';
                
                console.log('Fazendo requisição AJAX...');
                // Verificar se o token CSRF está disponível
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                if (!csrfToken) {
                    console.error('Token CSRF não encontrado!');
                    alert('Erro: Token CSRF não encontrado. Recarregue a página.');
                    return;
                }
                
                console.log('Token CSRF encontrado:', csrfToken.getAttribute('content').substring(0, 10) + '...');
                
                // Fazer requisição AJAX
                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken.getAttribute('content'),
                        'Accept': 'application/json',
                        'Content-Type': 'application/x-www-form-urlencoded'
                    },
                    body: new FormData(form)
                })
                .then(response => {
                    console.log('Resposta recebida:', response.status, response.statusText);
                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Dados recebidos:', data);
                    console.log('NFe temporária:', data.nfe_temporaria);
                    console.log('NFe emitida:', data.nfe_emitida);
                    console.log('Ordem ID:', data.ordem_id);
                    
                                            if (data.success) {
                            // Exibir mensagem de sucesso com estilo melhorado
                            const alertDiv = document.createElement('div');
                            alertDiv.className = 'alert alert-success';
                            alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; left:50%; transform:translateX(-50%); padding:15px 25px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.15); font-weight:bold; font-size:16px; min-width:300px; text-align:center;';
                            alertDiv.innerHTML = '<i class="fas fa-check-circle"></i> ' + data.message;
                            document.body.insertAdjacentElement('afterbegin', alertDiv);
                            
                            // Se NFe foi emitida, fazer download automático
                            if (data.nfe_emitida && data.ordem_id) {
                                console.log('NFe emitida, iniciando download automático...');
                                
                                // Função para baixar arquivo
                                function downloadFile(url, filename) {
                                    console.log('Baixando:', filename, 'de:', url);
                                    
                                    fetch(url)
                                        .then(response => {
                                            if (response.ok) {
                                                return response.blob();
                                            } else {
                                                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                                            }
                                        })
                                        .then(blob => {
                                            const url = window.URL.createObjectURL(blob);
                                            const a = document.createElement('a');
                                            a.style.display = 'none';
                                            a.href = url;
                                            a.download = filename;
                                            document.body.appendChild(a);
                                            a.click();
                                            window.URL.revokeObjectURL(url);
                                            document.body.removeChild(a);
                                            console.log('✅ Download concluído:', filename);
                                        })
                                        .catch(error => {
                                            console.error('❌ Erro ao baixar', filename, ':', error);
                                            // Não mostrar alerta de erro, apenas log
                                        });
                                }
                                
                                // Download do PDF
                                setTimeout(() => {
                                    const pdfUrl = data.download_pdf_url;
                                    console.log('URL do PDF:', pdfUrl);
                                    downloadFile(pdfUrl, `danfe_ordem_${data.ordem_id}.pdf`);
                                }, 500);
                                
                                // Download do XML
                                setTimeout(() => {
                                    const xmlUrl = data.download_xml_url;
                                    console.log('URL do XML:', xmlUrl);
                                    downloadFile(xmlUrl, `nfe_ordem_${data.ordem_id}.xml`);
                                }, 1000);
                            }
                            
                            // Fazer a mensagem desaparecer em 3 segundos e redirecionar
                            setTimeout(() => {
                                alertDiv.style.opacity = '0';
                                alertDiv.style.transition = 'opacity 0.5s ease';
                                
                                setTimeout(() => {
                                    // Redirecionar para a listagem de ordens
                                    window.location.href = '{{ route("ordens.index") }}';
                                }, 500);
                            }, 3000);
                        
                    } else {
                        // Exibir mensagem de erro com estilo melhorado
                        const alertDiv = document.createElement('div');
                        alertDiv.className = 'alert alert-danger';
                        alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; left:50%; transform:translateX(-50%); padding:15px 25px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.15); font-weight:bold; font-size:16px; min-width:300px; text-align:center;';
                        alertDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> ' + data.message;
                        document.body.insertAdjacentElement('afterbegin', alertDiv);
                        
                        // Fazer a mensagem desaparecer em 3 segundos e redirecionar
                        setTimeout(() => {
                            alertDiv.style.opacity = '0';
                            alertDiv.style.transition = 'opacity 0.5s ease';
                            
                            setTimeout(() => {
                                // Redirecionar para a listagem de ordens
                                window.location.href = '{{ route("ordens.index") }}';
                            }, 500);
                        }, 3000);
                    }
                })
                .catch(error => {
                    console.error('Erro na requisição:', error);
                    
                    // Exibir mensagem de erro com estilo melhorado
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'alert alert-danger';
                    alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; left:50%; transform:translateX(-50%); padding:15px 25px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.15); font-weight:bold; font-size:16px; min-width:300px; text-align:center;';
                    alertDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Erro ao processar a requisição. Tente novamente.';
                    document.body.insertAdjacentElement('afterbegin', alertDiv);
                    
                    // Reabilitar botão
                    button.disabled = false;
                    button.textContent = 'Concluir';
                    
                    // Limpar flag de processamento
                    form.dataset.processing = 'false';
                    
                    // Fazer a mensagem desaparecer em 3 segundos e redirecionar
                    setTimeout(() => {
                        alertDiv.style.opacity = '0';
                        alertDiv.style.transition = 'opacity 0.5s ease';
                        
                        setTimeout(() => {
                            // Redirecionar para a listagem de ordens
                            window.location.href = '{{ route("ordens.index") }}';
                        }, 500);
                    }, 3000);
                });
            });
        });

        // Interceptar envio do formulário de forçar geração de NFe
        document.querySelectorAll('.form-forcar-nfe').forEach(function(form) {
            console.log('Formulário forçar NFe encontrado:', form.action);
            
            form.addEventListener('submit', function(e) {
                console.log('Formulário forçar NFe submetido!');
                e.preventDefault();
                
                const button = form.querySelector('.btn-forcar-nfe');
                const ordemId = button.getAttribute('data-ordem-id');
                
                console.log('Ordem ID para forçar NFe:', ordemId);
                
                if (confirm('Tem certeza que deseja gerar NFe para esta ordem de serviço?')) {
                    // Desabilitar botão para evitar múltiplos cliques
                    button.disabled = true;
                    button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Gerando...';
                    
                    console.log('Fazendo requisição AJAX para forçar NFe...');
                    // Fazer requisição AJAX
                    fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: new FormData(form)
                    })
                    .then(response => {
                        console.log('Resposta recebida (forçar NFe):', response.status, response.statusText);
                        if (!response.ok) {
                            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        console.log('Dados recebidos (forçar NFe):', data);
                        
                        if (data.success) {
                            // Exibir mensagem de sucesso com estilo melhorado
                            const alertDiv = document.createElement('div');
                            alertDiv.className = 'alert alert-success';
                            alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; left:50%; transform:translateX(-50%); padding:15px 25px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.15); font-weight:bold; font-size:16px; min-width:300px; text-align:center;';
                            alertDiv.innerHTML = '<i class="fas fa-check-circle"></i> ' + data.message;
                            document.body.insertAdjacentElement('afterbegin', alertDiv);
                            
                            // Se NFe foi emitida, fazer download automático
                            if (data.nfe_emitida && data.ordem_id) {
                                console.log('NFe emitida (forçada), iniciando download automático...');
                                
                                // Função para baixar arquivo
                                function downloadFile(url, filename) {
                                    console.log('Baixando:', filename, 'de:', url);
                                    
                                    fetch(url)
                                        .then(response => {
                                            if (response.ok) {
                                                return response.blob();
                                            } else {
                                                throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                                            }
                                        })
                                        .then(blob => {
                                            const url = window.URL.createObjectURL(blob);
                                            const a = document.createElement('a');
                                            a.style.display = 'none';
                                            a.href = url;
                                            a.download = filename;
                                            document.body.appendChild(a);
                                            a.click();
                                            window.URL.revokeObjectURL(url);
                                            document.body.removeChild(a);
                                            console.log('✅ Download concluído:', filename);
                                        })
                                        .catch(error => {
                                            console.error('❌ Erro ao baixar', filename, ':', error);
                                            // Não mostrar alerta de erro, apenas log
                                        });
                                }
                                
                                // Download do PDF
                                setTimeout(() => {
                                    const pdfUrl = data.download_pdf_url;
                                    console.log('URL do PDF (forçado):', pdfUrl);
                                    downloadFile(pdfUrl, `danfe_ordem_${data.ordem_id}.pdf`);
                                }, 500);
                                
                                // Download do XML
                                setTimeout(() => {
                                    const xmlUrl = data.download_xml_url;
                                    console.log('URL do XML (forçado):', xmlUrl);
                                    downloadFile(xmlUrl, `nfe_ordem_${data.ordem_id}.xml`);
                                }, 1000);
                            }
                            
                            // Fazer a mensagem desaparecer em 3 segundos e redirecionar
                            setTimeout(() => {
                                alertDiv.style.opacity = '0';
                                alertDiv.style.transition = 'opacity 0.5s ease';
                                
                                setTimeout(() => {
                                    // Redirecionar para a listagem de ordens
                                    window.location.href = '{{ route("ordens.index") }}';
                                }, 500);
                            }, 3000);
                            
                        } else {
                            // Exibir mensagem de erro com estilo melhorado
                            const alertDiv = document.createElement('div');
                            alertDiv.className = 'alert alert-danger';
                            alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; left:50%; transform:translateX(-50%); padding:15px 25px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.15); font-weight:bold; font-size:16px; min-width:300px; text-align:center;';
                            alertDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> ' + data.message;
                            document.body.insertAdjacentElement('afterbegin', alertDiv);
                            
                            // Reabilitar botão
                            button.disabled = false;
                            button.innerHTML = '<i class="fas fa-file-invoice"></i> Gerar NFe';
                            
                            // Fazer a mensagem desaparecer em 3 segundos e redirecionar
                            setTimeout(() => {
                                alertDiv.style.opacity = '0';
                                alertDiv.style.transition = 'opacity 0.5s ease';
                                
                                setTimeout(() => {
                                    // Redirecionar para a listagem de ordens
                                    window.location.href = '{{ route("ordens.index") }}';
                                }, 500);
                            }, 3000);
                        }
                    })
                    .catch(error => {
                        console.error('Erro na requisição (forçar NFe):', error);
                        
                        // Exibir mensagem de erro com estilo melhorado
                        const alertDiv = document.createElement('div');
                        alertDiv.className = 'alert alert-danger';
                        alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; left:50%; transform:translateX(-50%); padding:15px 25px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.15); font-weight:bold; font-size:16px; min-width:300px; text-align:center;';
                        alertDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Erro ao gerar NFe. Tente novamente.';
                        document.body.insertAdjacentElement('afterbegin', alertDiv);
                        
                        // Reabilitar botão
                        button.disabled = false;
                        button.innerHTML = '<i class="fas fa-file-invoice"></i> Gerar NFe';
                        
                        // Fazer a mensagem desaparecer em 3 segundos e redirecionar
                        setTimeout(() => {
                            alertDiv.style.opacity = '0';
                            alertDiv.style.transition = 'opacity 0.5s ease';
                            
                            setTimeout(() => {
                                // Redirecionar para a listagem de ordens
                                window.location.href = '{{ route("ordens.index") }}';
                            }, 500);
                        }, 3000);
                    });
                }
            });
        });
    }
    
    // Múltiplas formas de inicializar o script
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', inicializarNFe);
    } else {
        inicializarNFe();
    }
    
    // Fallback adicional
    window.addEventListener('load', function() {
        console.log('Window load event - verificando se scripts foram inicializados...');
        if (!window.nfeScriptsInicializados) {
            console.log('Scripts não inicializados, tentando novamente...');
            inicializarNFe();
        }
    });
    
    // Fallback: verificar se estamos na página de conclusão e redirecionar
    if (window.location.pathname.includes('/concluir')) {
        console.log('Página de conclusão detectada, aguardando processamento...');
        
        // Aguardar 2 segundos e verificar se ainda estamos na página
        setTimeout(() => {
            if (window.location.pathname.includes('/concluir')) {
                console.log('Redirecionamento de fallback ativado');
                window.location.href = '{{ route("ordens.index") }}';
            }
        }, 2000);
    }
    
    // Marcar scripts como inicializados
    window.nfeScriptsInicializados = true;
</script>



<!-- SOLUÇÃO DIRETA - NFe -->
<script>
// SOLUÇÃO DIRETA - NFe
console.log('=== SOLUÇÃO DIRETA NFe ===');

// Aguardar página carregar
window.addEventListener('load', function() {
    console.log('Página carregada, procurando formulários...');
    
    // Procurar formulários de conclusão
    const forms = document.querySelectorAll('form');
    console.log('Formulários encontrados:', forms.length);
    
    forms.forEach(function(form, index) {
        console.log('Formulário', index, ':', form.action);
        
        // Verificar se é formulário de conclusão
        if (form.action.includes('/concluir')) {
            console.log('Formulário de conclusão encontrado!');
            
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                console.log('Formulário interceptado!');
                
                // Fazer requisição AJAX
                fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: new FormData(form)
                })
                .then(response => response.json())
                .then(data => {
                    console.log('Resposta completa:', data);
                    console.log('Tipo de documento:', data.tipo_documento);
                    console.log('URL do PDF:', data.download_pdf_url);
                    
                    if (data.success) {
                        // Baixar NFe ou Documento de Serviço (sem abrir nova aba)
                        if (data.download_pdf_url) {
                            console.log('Iniciando download do PDF...');
                            const link = document.createElement('a');
                            link.href = data.download_pdf_url;
                            
                            // Definir nome do arquivo baseado no tipo de documento
                            if (data.tipo_documento === 'documento_servico') {
                                link.download = 'documento_servico_' + data.ordem_id + '.pdf';
                                console.log('Baixando documento de serviço:', link.download);
                            } else {
                                link.download = 'danfe_ordem_' + data.ordem_id + '.pdf';
                                console.log('Baixando DANFE:', link.download);
                            }
                            
                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);
                            console.log('Download iniciado');
                        } else {
                            console.log('Nenhuma URL de PDF encontrada na resposta');
                        }
                        if (data.download_xml_url) {
                            const link = document.createElement('a');
                            link.href = data.download_xml_url;
                            link.download = 'nfe_ordem_' + data.ordem_id + '.xml';
                            document.body.appendChild(link);
                            link.click();
                            document.body.removeChild(link);
                        }
                        
                        // Redirecionar
                        setTimeout(() => {
                            window.location.href = '/ordens';
                        }, 2000);
                    }
                })
                .catch(error => {
                    console.error('Erro:', error);
                    // Redirecionar mesmo com erro
                    setTimeout(() => {
                        window.location.href = '/ordens';
                    }, 2000);
                });
            });
        }
    });
    });
</script>
@endsection 