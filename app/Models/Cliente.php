<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'cpf_cnpj',
        'ie',
        'email',
        'telefone',
        'endereco',
        'numero',
        'complemento',
        'bairro',
        'cidade',
        'estado',
        'cep',
        'observacoes',
        'credencial_id',
    ];

    public function credencial()
    {
        return $this->belongsTo(Credencial::class);
    }

    public function vendas()
    {
        return $this->hasMany(Venda::class, 'cliente_id');
    }
}
