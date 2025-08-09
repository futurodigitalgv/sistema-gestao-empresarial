<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Cliente;

class OrdemServico extends Model
{
    use HasFactory;

    protected $fillable = [
        'credencial_id',
        'cliente_id',
        'descricao_servico',
        'orcamento',
        'custos',
        'status',
        'aprovado_reprovado',
        'validade_orcamento',
        'ciente_assinatura_cliente',
        'data_assinatura',
        'hora_assinatura',
        'observacoes',
        'gerar_nfe',
        'nfe_emitida',
        // Campos de pagamento
        'tipo_pagamento',
        'parcelas',
        'juros_percentual',
        'melhor_dia_vencimento',
    ];

    protected $casts = [
        'orcamento' => 'float',
        'custos' => 'float',
        'juros_percentual' => 'decimal:2',
        'gerar_nfe' => 'boolean',
        'nfe_emitida' => 'boolean',
        'ciente_assinatura_cliente' => 'boolean',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function credencial()
    {
        return $this->belongsTo(Credencial::class);
    }

    public function parcelas()
    {
        return $this->hasMany(Parcela::class, 'ordem_servico_id');
    }
}
