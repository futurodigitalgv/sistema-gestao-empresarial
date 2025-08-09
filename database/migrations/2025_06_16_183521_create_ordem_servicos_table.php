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
        Schema::create('ordem_servicos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('credencial_id')->constrained('credenciais')->onDelete('cascade');
            $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
            $table->text('descricao_servico');
            $table->decimal('orcamento', 10, 2);
            $table->decimal('custos', 10, 2)->nullable();
            $table->text('observacoes')->nullable();
            $table->string('status')->default('pendente'); // pendente, concluido, reprovado
            $table->string('aprovado_reprovado')->default('pendente'); // pendente, aprovado, reprovado
            $table->date('validade_orcamento')->nullable();
            $table->boolean('ciente_assinatura_cliente')->default(false);
            $table->date('data_assinatura')->nullable();
            $table->time('hora_assinatura')->nullable();
            $table->boolean('gerar_nfe')->default(false);
            $table->boolean('nfe_emitida')->default(false);
            // Campos para pagamento
            $table->string('tipo_pagamento')->nullable(); // dinheiro, pix, cartao_credito, cartao_debito, boleto
            $table->integer('parcelas')->nullable(); // 1 a 12
            $table->decimal('juros_percentual', 5, 2)->nullable();
            $table->integer('melhor_dia_vencimento')->nullable(); // 1 a 28
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ordem_servicos');
    }
};
