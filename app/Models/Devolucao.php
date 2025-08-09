<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Devolucao extends Model
{
    use HasFactory;

    protected $table = 'devolucoes';

    protected $fillable = [
        'venda_id',
        'cliente_id',
        'credencial_id',
        'data_devolucao',
        'status',
        'tipo',
        'motivo',
        'observacoes',
        'valor_total',
        'gerar_nfe',
        'nfe_numero',
        'nfe_chave',
        'nfe_status'
    ];

    protected $casts = [
        'data_devolucao' => 'date',
        'valor_total' => 'decimal:2',
        'gerar_nfe' => 'boolean',
    ];

    // Relacionamentos
    public function venda()
    {
        return $this->belongsTo(Venda::class);
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function credencial()
    {
        return $this->belongsTo(Credencial::class);
    }

    public function itens()
    {
        return $this->hasMany(DevolucaoItem::class);
    }

    // Scopes
    public function scopePendentes($query)
    {
        return $query->where('status', 'pendente');
    }

    public function scopeAprovadas($query)
    {
        return $query->where('status', 'aprovada');
    }

    public function scopeConcluidas($query)
    {
        return $query->where('status', 'concluida');
    }

    public function scopePorCredencial($query, $credencialId)
    {
        return $query->where('credencial_id', $credencialId);
    }

    // Acessors
    public function getStatusLabelAttribute()
    {
        $labels = [
            'pendente' => 'Pendente',
            'aprovada' => 'Aprovada',
            'rejeitada' => 'Rejeitada',
            'concluida' => 'Concluída'
        ];

        return $labels[$this->status] ?? $this->status;
    }

    public function getTipoLabelAttribute()
    {
        $labels = [
            'devolucao' => 'Devolução',
            'troca' => 'Troca',
            'estorno' => 'Estorno'
        ];

        return $labels[$this->tipo] ?? $this->tipo;
    }

    public function getNfeStatusLabelAttribute()
    {
        if (!$this->nfe_status) return 'Não solicitada';
        
        $labels = [
            'pendente' => 'Pendente',
            'emitida' => 'Emitida',
            'cancelada' => 'Cancelada'
        ];

        return $labels[$this->nfe_status] ?? $this->nfe_status;
    }
}
