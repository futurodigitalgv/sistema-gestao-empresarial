<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parcela extends Model
{
    use HasFactory;

    protected $fillable = [
        'venda_id',
        'ordem_servico_id',
        'cliente_id',
        'numero_parcela',
        'valor_parcela',
        'data_vencimento',
        'status',
        'data_pagamento',
        'observacoes',
    ];

    protected $casts = [
        'valor_parcela' => 'decimal:2',
        'data_vencimento' => 'date',
        'data_pagamento' => 'date',
    ];

    public function venda()
    {
        return $this->belongsTo(Venda::class);
    }

    public function ordemServico()
    {
        return $this->belongsTo(OrdemServico::class);
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    // Scope para parcelas pendentes
    public function scopePendentes($query)
    {
        return $query->where('status', 'pendente');
    }

    // Scope para parcelas atrasadas
    public function scopeAtrasadas($query)
    {
        return $query->where('status', 'pendente')
                    ->where('data_vencimento', '<', now()->toDateString());
    }

    // Scope para parcelas pagas
    public function scopePagas($query)
    {
        return $query->where('status', 'pago');
    }
}
