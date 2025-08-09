<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Milon\Barcode\DNS1D;

class EtiquetaController extends Controller
{
    public function imprimir($id)
    {
        // Busca o produto e verifica se pertence à credencial do usuário logado
        $produto = Produto::where('id', $id)
            ->where('credencial_id', auth()->user()->credencial_id)
            ->firstOrFail();

        // Gera o código de barras
        $barcode = new DNS1D();

        $codeToUse = null;
        if (!empty($produto->codigo_barras)) {
            $codeToUse = $produto->codigo_barras;
        } elseif (!empty($produto->codigo)) {
            $codeToUse = $produto->codigo;
        }

        if (empty($codeToUse)) {
            return redirect()->back()->withErrors(['barcode' => 'O produto não possui código de barras nem código de produto para gerar a etiqueta.']);
        }

        $barcodeHtml = $barcode->getBarcodeHTML($codeToUse, 'C128');

        // Gera o PDF
        $pdf = Pdf::loadView('etiquetas.pdf', [
            'produto' => $produto,
            'barcodeHtml' => $barcodeHtml,
            'codeToUse' => $codeToUse
        ]);

        // Configura o PDF para ser exibido no navegador
        return $pdf->stream('etiqueta-' . $codeToUse . '.pdf');
    }

    public function imprimirMultiplas(Request $request)
    {
        // Valida os IDs dos produtos
        $request->validate([
            'produtos' => 'required|array',
            'produtos.*' => 'exists:produtos,id'
        ]);

        // Busca os produtos da credencial do usuário
        $produtos = Produto::whereIn('id', $request->produtos)
            ->where('credencial_id', auth()->user()->credencial_id)
            ->get();

        // Gera códigos de barras para cada produto
        $barcode = new DNS1D();
        $produtosComBarcode = $produtos->map(function($produto) use ($barcode) {
            $codeToUse = null;
            if (!empty($produto->codigo_barras)) {
                $codeToUse = $produto->codigo_barras;
            } elseif (!empty($produto->codigo)) {
                $codeToUse = $produto->codigo;
            }

            if (empty($codeToUse)) {
                $produto->barcodeHtml = ''; // Define como vazio se não houver código de barras nem código de produto
                $produto->codeToUse = '';
            } else {
                $produto->barcodeHtml = $barcode->getBarcodeHTML($codeToUse, 'C128');
                $produto->codeToUse = $codeToUse;
            }
            return $produto;
        });

        // Gera o PDF com múltiplas etiquetas
        $pdf = Pdf::loadView('etiquetas.multiples', [
            'produtos' => $produtosComBarcode
        ]);

        return $pdf->stream('etiquetas-multiplas.pdf');
    }
}
