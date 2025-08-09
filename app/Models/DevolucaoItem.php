<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DevolucaoItem extends Model
{
    use HasFactory;

    protected $table = 'devolucao_itens';

    protected $fillable = [
        'devolucao_id',
        'produto_id',
        'venda_item_id',
        'quantidade',
        'valor_unitario',
        'valor_total',
        'motivo_item',
        'observacoes_item',
        'estoque_ajustado'
    ];

    protected $casts = [
        'valor_unitario' => 'decimal:2',
        'valor_total' => 'decimal:2',
        'estoque_ajustado' => 'boolean',
    ];

    // Relacionamentos
    public function devolucao()
    {
        return $this->belongsTo(Devolucao::class);
    }

    public function produto()
    {
        return $this->belongsTo(Produto::class);
    }

    // Relacionamento removido pois a tabela venda_itens pode não existir
    // public function vendaItem()
    // {
    //     return $this->belongsTo(VendaItem::class);
    // }

    // Scopes
    public function scopeEstoqueNaoAjustado($query)
    {
        return $query->where('estoque_ajustado', false);
    }

    public function scopeEstoqueAjustado($query)
    {
        return $query->where('estoque_ajustado', true);
    }

    // Métodos
    public function ajustarEstoque()
    {
        if ($this->estoque_ajustado) {
            return false; // Já foi ajustado
        }

        $produto = $this->produto;
        if (!$produto) {
            return false;
        }

        // Adiciona a quantidade de volta ao estoque
        $produto->quantidade += $this->quantidade;
        $produto->save();

        // Marca como ajustado
        $this->estoque_ajustado = true;
        $this->save();

        return true;
    }

    public function reverterAjusteEstoque()
    {
        if (!$this->estoque_ajustado) {
            return false; // Não foi ajustado
        }

        $produto = $this->produto;
        if (!$produto) {
            return false;
        }

        // Remove a quantidade do estoque
        $produto->quantidade -= $this->quantidade;
        $produto->save();

        // Marca como não ajustado
        $this->estoque_ajustado = false;
        $this->save();

        return true;
    }
}
