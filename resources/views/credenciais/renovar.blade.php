<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Renovar Plano</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full space-y-8 p-8 bg-white rounded-lg shadow-lg">
            <h2 class="mt-6 text-center text-2xl font-extrabold text-gray-900">
                @if($credencial->plano === 'gratis')
                    Período Gratuito Expirado
                @else
                    Renovar Plano
                @endif
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                @if($credencial->plano === 'gratis')
                    Seu período gratuito de 7 dias para <b>{{ $credencial->nome }}</b> expirou.<br>
                    Escolha um plano para continuar usando o sistema.
                @else
                    Sua empresa <b>{{ $credencial->nome }}</b> está com o plano vencido ou inativo.<br>
                    Escolha um novo plano para continuar usando o sistema.
                @endif
            </p>
            <div class="mt-4 text-center text-base text-gray-700">
                <b>Início da Vigência:</b> {{ \Carbon\Carbon::parse($data_inicio)->format('d/m/Y') }}<br>
                <b>Fim da Vigência:</b> {{ $credencial->data_expiracao ? \Carbon\Carbon::parse($credencial->data_expiracao)->format('d/m/Y') : '-' }}
            </div>
            <div class="mt-6">
                <form action="{{ route('credenciais.checkoutMercadoPago', $credencial->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 gap-4">
                        <button name="plano" value="teste" type="submit" class="w-full py-2 px-4 bg-green-600 text-white rounded hover:bg-green-700 transition">
                            Renovar Teste (R$ 0,50)
                        </button>
                        <button name="plano" value="mensal" type="submit" class="w-full py-2 px-4 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
                            Renovar Mensal (R$ 50)
                        </button>
                        <button name="plano" value="semestral" type="submit" class="w-full py-2 px-4 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
                            Renovar Semestral (R$ 270)
                        </button>
                        <button name="plano" value="anual" type="submit" class="w-full py-2 px-4 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">
                            Renovar Anual (R$ 480)
                        </button>
                    </div>
                </form>
            </div>

            <style>
                .btn-backup {
                    background: linear-gradient(90deg, #22c55e 60%, #16a34a 100%);
                    color: #fff !important;
                    border: none;
                    border-radius: 8px;
                    box-shadow: 0 2px 8px rgba(34,197,94,0.08);
                    font-size: 1.1rem;
                    font-weight: 600;
                    transition: background 0.2s, box-shadow 0.2s;
                }
                .btn-backup:hover {
                    background: linear-gradient(90deg, #16a34a 60%, #22c55e 100%);
                    box-shadow: 0 4px 16px rgba(34,197,94,0.18);
                }
                .btn-restore {
                    background: linear-gradient(90deg, #facc15 60%, #eab308 100%);
                    color: #fff !important;
                    border: none;
                    border-radius: 8px;
                    box-shadow: 0 2px 8px rgba(250,204,21,0.08);
                    font-size: 1.1rem;
                    font-weight: 600;
                    transition: background 0.2s, box-shadow 0.2s;
                }
                .btn-restore:hover {
                    background: linear-gradient(90deg, #eab308 60%, #facc15 100%);
                    box-shadow: 0 4px 16px rgba(250,204,21,0.18);
                }
                .upload-area {
                    background: #f3f4f6;
                    border-radius: 8px;
                    padding: 12px 16px;
                    margin-bottom: 10px;
                    width: 100%;
                    max-width: 320px;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                }
            </style>
            <div class="card mt-8 shadow-lg border-0" style="max-width: 480px; margin: 0 auto;">
                <div class="card-header bg-gradient-to-r from-indigo-600 to-blue-500 text-white text-lg font-semibold d-flex align-items-center">
                    <i class="fas fa-database me-2"></i> Backup da Credencial
                </div>
                <div class="card-body d-flex flex-column align-items-center gap-3">
                    <button id="btnBackup" class="w-100 btn-backup mb-3" style="max-width: 320px;">
                        <i class="fas fa-download me-1"></i> Fazer Backup
                    </button>
                    <form id="restoreForm" enctype="multipart/form-data" method="POST" action="/credencial/restore" class="w-100 d-flex flex-column align-items-center gap-2" style="max-width: 320px;">
                        @csrf
                        <div class="upload-area">
                            <label class="form-label mb-1 w-100 text-center" for="backup_file"><i class="fas fa-upload me-1"></i>Escolher arquivo de backup (.json)</label>
                            <input type="file" name="backup_file" id="backup_file" accept=".json" required class="form-control mb-2 w-100" style="max-width: 320px;">
                        </div>
                        <button type="submit" class="w-100 btn-restore mt-2">
                            <i class="fas fa-undo me-1"></i> Restaurar Backup
                        </button>
                    </form>
                    <div id="restoreSuccess" class="alert alert-success mt-3 d-none text-center"></div>
                </div>
            </div>
            <div class="text-center mt-4">
                <a href="/dashboard" class="btn btn-primary btn-lg" style="background: linear-gradient(90deg, #6366f1 60%, #2563eb 100%); color: #fff; border: none; border-radius: 8px; font-weight: 600; box-shadow: 0 2px 8px rgba(99,102,241,0.08); max-width: 320px; width: 100%; transition: background 0.2s, box-shadow 0.2s;">
                    <i class="fas fa-arrow-left me-1"></i> Voltar para o Dashboard
                </a>
            </div>
        </div>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var btnBackup = document.getElementById('btnBackup');
        var csrf = document.querySelector('meta[name="csrf-token"]');
        if (btnBackup && csrf) {
            btnBackup.addEventListener('click', function() {
                fetch('/credencial/backup', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf.getAttribute('content')
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.download_url) {
                        window.location.href = data.download_url;
                    } else {
                        alert(data.message || 'Erro ao gerar backup.');
                    }
                });
            });
        }

        // Intercepta o submit do restore para mostrar mensagem e redirecionar
        var restoreForm = document.getElementById('restoreForm');
        if (restoreForm) {
            restoreForm.addEventListener('submit', function(e) {
                e.preventDefault();
                var formData = new FormData(restoreForm);
                fetch('/credencial/restore', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrf ? csrf.getAttribute('content') : ''
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    var msg = document.getElementById('restoreSuccess');
                    if (data.success) {
                        msg.textContent = data.message || 'Backup restaurado com sucesso!';
                        msg.classList.remove('d-none');
                        setTimeout(function() {
                            window.location.href = '/dashboard';
                        }, 2000);
                    } else {
                        msg.textContent = data.message || 'Erro ao restaurar backup.';
                        msg.classList.remove('d-none');
                        msg.classList.add('alert-danger');
                    }
                });
            });
        }
    });
    </script>
</body>
</html> 