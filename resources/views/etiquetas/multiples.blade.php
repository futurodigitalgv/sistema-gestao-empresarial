<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Etiquetas Múltiplas</title>
    <style>
        body {
            font-family: 'DejaVu Sans', sans-serif;
            margin: 0;
            padding: 0;
        }
        /* Define o layout para múltiplos produtos em uma página */
        .etiquetas-container {
            display: flex;
            flex-wrap: wrap;
            width: 210mm; /* A4 width */
            height: 297mm; /* A4 height */
            page-break-after: always;
        }
        .etiqueta {
            width: 40mm;
            height: 25mm;
            padding: 1mm;
            margin: 0.5mm;
            border: none;
            box-shadow: none;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
            box-sizing: border-box;
            overflow: hidden;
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
            margin-bottom: 0mm;
        }
        .produto-codigo-texto {
            font-size: 10px;
            color: #000;
            margin: 0;
            text-align: center;
            line-height: 1;
            margin-bottom: 0mm;
        }
        .produto-preco {
            font-size: 12px;
            font-weight: bold;
            color: #2d3748;
            text-align: center;
            margin: 0;
            line-height: 1.2;
        }
        .empresa-info {
            font-size: 8px;
            color: #718096;
            text-align: center;
            margin: 0;
            padding: 0;
            line-height: 1;
            position: absolute;
            bottom: 0.5mm;
            left: 0;
            right: 0;
        }
        @media print {
            body {
                width: 210mm;
                height: 297mm;
                margin: 0;
                padding: 0;
            }
            .etiquetas-container {
                width: 210mm;
                height: 297mm;
                page-break-after: always;
                display: flex; /* Garante o flexbox no print */
                flex-wrap: wrap; /* Garante o wrap no print */
            }
            .etiqueta {
                page-break-inside: avoid;
                break-inside: avoid;
                margin: 0.5mm; /* Manter margem no print para espaçamento */
            }
        }
    </style>
</head>
<body>
    <div class="etiquetas-container">
        @foreach($produtos as $produto)
            <div class="etiqueta">
                <div class="produto-nome">{{ $produto->nome }}</div>
                
                @if(!empty($produto->codeToUse))
                <div class="produto-codigo-texto">{{ $produto->codeToUse }}</div>
                @endif

                <div class="produto-preco">
                    R$ {{ number_format($produto->preco, 2, ',', '.') }}
                </div>

                <div class="empresa-info">
                    {{ auth()->user()->credencial->nome }}
                </div>
            </div>
        @endforeach
    </div>
</body>
</html> 