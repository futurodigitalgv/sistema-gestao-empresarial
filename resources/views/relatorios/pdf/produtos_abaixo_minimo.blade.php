@php
    $credencial = Auth::user()->credencial;
@endphp
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Produtos Abaixo do Estoque Mínimo</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f7f7f7; }
        .container { background: #fff; border-radius: 8px; padding: 32px; margin: 24px auto; width: 95%; max-width: 900px; border: 1px solid #e0e0e0; }
        .header { text-align: center; margin-bottom: 24px; }
        .header h2 { margin: 0; font-size: 2.1em; }
        .header small { color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        th, td { border: 1px solid #e0e0e0; padding: 8px 10px; text-align: left; }
        th { background: #f0f0f0; }
        .footer { margin-top: 32px; text-align: right; color: #888; font-size: 0.95em; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>{{ $credencial->nome_fantasia ?? 'Empresa' }}</h2>
        <small>{{ $credencial->endereco ?? '' }} | {{ $credencial->telefone ?? '' }}</small>
        <h3 style="margin-top:18px; color:#dc2626;">Produtos Abaixo do Estoque Mínimo</h3>
    </div>
    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Fornecedor</th>
                <th>Preço Venda</th>
                <th>Preço Custo</th>
                <th>Estoque</th>
                <th>Estoque Mínimo</th>
                <th>Sugestão de Compra</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produtos as $produto)
                <tr>
                    <td>{{ $produto->nome }}</td>
                    <td>{{ $produto->fornecedor->nome_fantasia ?? '-' }}</td>
                    <td>R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
                    <td>R$ {{ number_format($produto->preco_custo, 2, ',', '.') }}</td>
                    <td>{{ $produto->quantidade }}</td>
                    <td>{{ $produto->estoque_minimo }}</td>
                    <td>
                        @php
                            $media30d = $produto->vendaItems()->whereHas('venda', function($q) {
                                $q->where('tipo', 'venda')->whereDate('created_at', '>=', now()->subDays(30));
                            })->sum('quantidade') / 30;
                            $sugestao = max(0, ceil($produto->estoque_minimo + $media30d - $produto->quantidade));
                        @endphp
                        {{ $sugestao }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="footer">
        Gerado em {{ now()->format('d/m/Y H:i') }}
    </div>
</div>
</body>
</html> 