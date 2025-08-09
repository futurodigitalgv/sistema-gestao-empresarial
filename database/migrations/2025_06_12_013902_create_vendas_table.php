<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vendas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('credencial_id')->constrained('credenciais')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('cliente_id')->nullable()->constrained('clientes')->onDelete('set null');
            $table->string('tipo')->default('venda'); // 'venda' ou 'orcamento'
            $table->string('status')->default('pendente'); // 'pendente', 'concluido', 'cancelado', 'valido', 'expirado', 'aprovado'
            $table->decimal('desconto_valor', 10, 2)->default(0);
            $table->decimal('desconto_percentual', 5, 2)->default(0);
            $table->decimal('valor_total', 10, 2);
            $table->decimal('juros_percentual', 5, 2)->nullable();
            $table->string('tipo_pagamento')->nullable(); // dinheiro, pix, cartao_credito, boleto
            $table->integer('parcelas')->nullable(); // 1 a 12
            $table->text('observacoes')->nullable();
            $table->timestamp('data_validade_orcamento')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendas');
    }
};
