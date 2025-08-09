// Script NFe - Para ser incluído diretamente na página
console.log('=== SCRIPT NFE DIRETO CARREGADO ===');

// Função para inicializar quando DOM estiver pronto
function inicializarNFeDireto() {
    console.log('Inicializando scripts NFe direto...');
    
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
                            window.location.href = '/ordens';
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
                            window.location.href = '/ordens';
                        }, 500);
                    }, 3000);
                }
                
                // Limpar flag de processamento
                form.dataset.processing = 'false';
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
                        window.location.href = '/ordens';
                    }, 500);
                }, 3000);
            });
        });
    });
    
    // Interceptar envio do formulário de forçar NFe
    const formsForcarNFe = document.querySelectorAll('.form-forcar-nfe');
    console.log('Formulários forçar NFe encontrados:', formsForcarNFe.length);
    
    formsForcarNFe.forEach(function(form) {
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
                
                // Verificar se o token CSRF está disponível
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                if (!csrfToken) {
                    console.error('Token CSRF não encontrado!');
                    alert('Erro: Token CSRF não encontrado. Recarregue a página.');
                    return;
                }
                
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
                    console.log('Resposta recebida (forçar NFe):', response.status, response.statusText);
                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                    }
                    return response.json();
                })
                .then(data => {
                    console.log('Dados recebidos (forçar NFe):', data);
                    
                    if (data.success) {
                        // Exibir mensagem de sucesso
                        const alertDiv = document.createElement('div');
                        alertDiv.className = 'alert alert-success';
                        alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; left:50%; transform:translateX(-50%); padding:15px 25px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.15); font-weight:bold; font-size:16px; min-width:300px; text-align:center;';
                        alertDiv.innerHTML = '<i class="fas fa-check-circle"></i> ' + data.message;
                        document.body.insertAdjacentElement('afterbegin', alertDiv);
                        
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
                        
                        // Fazer a mensagem desaparecer em 3 segundos e redirecionar
                        setTimeout(() => {
                            alertDiv.style.opacity = '0';
                            alertDiv.style.transition = 'opacity 0.5s ease';
                            
                            setTimeout(() => {
                                // Redirecionar para a listagem de ordens
                                window.location.href = '/ordens';
                            }, 500);
                        }, 3000);
                        
                    } else {
                        console.log('Erro na resposta (forçar NFe):', data.message);
                        
                        // Exibir mensagem de erro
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
                                window.location.href = '/ordens';
                            }, 500);
                        }, 3000);
                    }
                })
                .catch(error => {
                    console.error('Erro na requisição (forçar NFe):', error);
                    
                    // Exibir mensagem de erro
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'alert alert-danger';
                    alertDiv.style.cssText = 'z-index:9999; position:fixed; top:20px; left:50%; transform:translateX(-50%); padding:15px 25px; border-radius:8px; box-shadow:0 4px 12px rgba(0,0,0,0.15); font-weight:bold; font-size:16px; min-width:300px; text-align:center;';
                    alertDiv.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Erro ao processar a requisição. Tente novamente.';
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
                            window.location.href = '/ordens';
                        }, 500);
                    }, 3000);
                });
            } else {
                console.log('Usuário cancelou a geração de NFe');
            }
        });
    });
}

// Múltiplas formas de inicializar o script
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', inicializarNFeDireto);
} else {
    inicializarNFeDireto();
}

// Fallback adicional
window.addEventListener('load', function() {
    console.log('Window load event - verificando se scripts foram inicializados...');
    if (!window.nfeScriptsInicializados) {
        console.log('Scripts não inicializados, tentando novamente...');
        inicializarNFeDireto();
    }
});

// Fallback: verificar se estamos na página de conclusão e redirecionar
if (window.location.pathname.includes('/concluir')) {
    console.log('Página de conclusão detectada, aguardando processamento...');
    
    // Aguardar 2 segundos e verificar se ainda estamos na página
    setTimeout(() => {
        if (window.location.pathname.includes('/concluir')) {
            console.log('Redirecionamento de fallback ativado');
            window.location.href = '/ordens';
        }
    }, 2000);
}

// Marcar scripts como inicializados
window.nfeScriptsInicializados = true;

console.log('Script NFe direto carregado com sucesso!'); 