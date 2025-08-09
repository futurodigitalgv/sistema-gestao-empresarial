<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Etiqueta - {{ $produto->nome }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 0;
            padding: 0;
            width: 40mm; /* Largura da etiqueta */
            height: 25mm; /* Altura da etiqueta */
            display: block;
        }
        .etiqueta {
            width: 100%;
            height: 100%;
            padding: 1.5mm; /* Restaurado para manter o padding da imagem de exemplo */
            margin: 0;
            border: 1px solid black; /* Adicionada borda */
            box-shadow: none;
            display: flex;
            flex-direction: column;
            justify-content: flex-start; /* Alinhar itens ao topo */
            align-items: center;
            box-sizing: border-box;
            overflow: hidden; /* Garantir que nada transborde */
            position: relative;
        }
        .produto-nome {
            font-size: 7px;
            font-weight: bold;
            margin: 0;
            padding: 0;
            color: #333;
            text-align: center;
            max-width: 100%;
            white-space: normal;
            word-break: break-word;
            line-height: 1;
            margin-bottom: 0mm; /* Eliminar margem inferior */
        }
        .produto-codigo-texto {
            font-size: 10px;
            font-weight: bold;
            color: #000;
            margin: 0;
            text-align: center;
            line-height: 1;
            margin-top: 0.5mm; /* Espaçamento após o nome */
            margin-bottom: 0mm; /* Eliminar margem inferior */
        }
        .produto-preco {
            font-size: 12px;
            font-weight: bold;
            color: #2d3748;
            text-align: center;
            margin: 0;
            line-height: 1.2;
            margin-top: 1mm; /* Espaçamento após o código */
            margin-bottom: 0mm; /* Eliminar margem inferior */
        }
        .empresa-info {
            font-size: 8px;
            color: #718096;
            text-align: center;
            margin: 0; /* Eliminar todas as margens */
            padding: 0;
            line-height: 1;
            position: absolute; /* Restaurar posicionamento absoluto */
            bottom: 1.5mm; /* Posicionar precisamente no rodapé (igual ao padding da etiqueta) */
            left: 0;
            right: 0;
        }
    </style>
</head>
<body>
    <div class="etiqueta">
        <div class="produto-nome">{{ $produto->nome }}</div>
        
        @if(!empty($codeToUse))
        <div class="produto-codigo-texto">{{ $codeToUse }}</div>
        <div style="margin: 0.5mm 0 0.5mm 0;">{!! $barcodeHtml !!}</div>
        @endif

        <div class="produto-preco">
            R$ {{ number_format($produto->preco, 2, ',', '.') }}
        </div>

        <div class="empresa-info">
            {{ auth()->user()->credencial->nome }}
        </div>
    </div>
</body>
</html> 