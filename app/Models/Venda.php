<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venda extends Model
{
    use HasFactory;

    protected $fillable = [
        'credencial_id',
        'user_id',
        'cliente_id',
        'tipo',
        'status',
        'desconto_valor',
        'desconto_percentual',
        'valor_total',
        'juros_percentual',
        'tipo_pagamento',
        'parcelas',
        'observacoes',
        'data_validade_orcamento',
        'numero_orcamento',
        'numero_venda',
        'nfe_emitida',
        'nfe_chave',
        'nfe_protocolo',
        'nfe_ambiente',
    ];

    // Valores possíveis para o status
    const STATUS_PENDENTE = 'pendente';
    const STATUS_CONCLUIDO = 'concluido';
    const STATUS_CANCELADO = 'cancelado';
    const STATUS_VALIDO = 'valido';
    const STATUS_EXPIRADO = 'expirado';
    const STATUS_APROVADO = 'aprovado';

    protected function casts(): array
    {
        return [
            'desconto_valor' => 'decimal:2',
            'desconto_percentual' => 'decimal:2',
            'valor_total' => 'decimal:2',
            'juros_percentual' => 'decimal:2',
            'data_validade_orcamento' => 'datetime',
        ];
    }

    public function credencial()
    {
        return $this->belongsTo(Credencial::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function itens()
    {
        return $this->hasMany(VendaItem::class, 'venda_id');
    }

    // Alias para compatibilidade
    public function items()
    {
        return $this->itens();
    }

    public function parcelas()
    {
        return $this->hasMany(Parcela::class);
    }

    // Scopes
    public function scopeNaoCanceladas($query)
    {
        return $query->where('status', '!=', self::STATUS_CANCELADO);
    }

    public function scopeCanceladas($query)
    {
        return $query->where('status', self::STATUS_CANCELADO);
    }
}
