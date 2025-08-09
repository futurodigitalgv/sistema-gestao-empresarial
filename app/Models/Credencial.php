<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Credencial extends Model
{
    protected $table = 'credenciais';
    protected $fillable = [
        'credencial', 'nome', 'ativo', 'plano', 'data_expiracao', 'isenta',
        'razao_social', 'nome_fantasia', 'cnpj', 'cpf', 'inscricao_estadual', 'inscricao_municipal',
        'regime_tributario', 'cnae', 'data_inicio_atividade', 'telefone', 'email',
        'responsavel_legal', 'cpf_responsavel', 'logradouro', 'numero', 'complemento',
        'bairro', 'municipio', 'codigo_ibge', 'uf', 'cep', 'pais',
        'logo', 'certificado_digital', 'senha_certificado'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}