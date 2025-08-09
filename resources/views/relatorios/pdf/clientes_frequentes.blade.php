@php
    $credencial = Auth::user()->credencial;
@endphp
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Clientes Mais Frequentes</title>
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
        <h3 style="margin-top:18px; color:#0ea5e9;">Clientes Mais Frequentes (Fidelidade)</h3>
    </div>
    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Telefone</th>
                <th>Total de Compras</th>
                <th>Volume de Compras</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clientes as $cliente)
                <tr>
                    <td>{{ $cliente->nome }}</td>
                    <td>{{ $cliente->telefone }}</td>
                    <td>{{ $cliente->total_compras }}</td>
                    <td>R$ {{ number_format($cliente->volume_compras, 2, ',', '.') }}</td>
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