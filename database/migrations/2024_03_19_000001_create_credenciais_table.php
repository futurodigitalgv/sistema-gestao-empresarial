<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('credenciais', function (Blueprint $table) {
            $table->id();
            $table->string('credencial')->unique();
            $table->string('nome')->unique();
            $table->boolean('ativo')->default(true);
            $table->string('plano')->nullable();
            $table->date('data_expiracao')->nullable();
            $table->boolean('isenta')->default(false);
            $table->string('razao_social');
            $table->string('nome_fantasia')->nullable();
            $table->string('cnpj', 18)->unique()->nullable();
            $table->string('cpf', 14)->unique()->nullable();
            $table->string('inscricao_estadual')->nullable();
            $table->string('inscricao_municipal')->nullable();
            $table->string('regime_tributario')->nullable();
            $table->string('cnae')->nullable();
            $table->date('data_inicio_atividade')->nullable();
            $table->string('telefone')->nullable();
            $table->string('email')->nullable();
            $table->string('responsavel_legal')->nullable();
            $table->string('cpf_responsavel', 14)->nullable();
            $table->string('logradouro')->nullable();
            $table->string('numero')->nullable();
            $table->string('complemento')->nullable();
            $table->string('bairro')->nullable();
            $table->string('municipio')->nullable();
            $table->string('codigo_ibge')->nullable();
            $table->string('uf', 2)->nullable();
            $table->string('cep', 9)->nullable();
            $table->string('pais')->default('Brasil');
            $table->string('logo')->nullable();
            $table->string('certificado_digital')->nullable();
            $table->string('senha_certificado')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('credenciais');
    }
}; 