<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Fornecedor;
use App\Models\VendaItem;

class Produto extends Model
{
    use HasFactory;

    protected $fillable = [
        'credencial_id',
        'nome',
        'codigo',
        'codigo_barras',
        'preco',
        'preco_custo',
        'comissao_percentual',
        'fornecedor_id',
        'quantidade',
        'estoque_minimo',
        'ncm',
        'cfop',
        'unidade',
        'cest',
        'origem',
    ];

    protected function casts(): array
    {
        return [
            'preco' => 'decimal:2',
            'preco_custo' => 'decimal:2',
            'comissao_percentual' => 'decimal:2',
        ];
    }

    public function credencial()
    {
        return $this->belongsTo(Credencial::class);
    }

    public function fornecedor()
    {
        return $this->belongsTo(Fornecedor::class);
    }

    public function vendaItems()
    {
        return $this->hasMany(VendaItem::class);
    }
}
