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
        Schema::create('devolucoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venda_id')->constrained('vendas')->onDelete('cascade');
            $table->foreignId('cliente_id')->constrained('clientes')->onDelete('cascade');
            $table->foreignId('credencial_id')->constrained('credenciais')->onDelete('cascade');
            $table->date('data_devolucao');
            $table->enum('status', ['pendente', 'aprovada', 'rejeitada', 'concluida'])->default('pendente');
            $table->enum('tipo', ['devolucao', 'troca', 'estorno'])->default('devolucao');
            $table->text('motivo');
            $table->text('observacoes')->nullable();
            $table->decimal('valor_total', 10, 2)->default(0);
            $table->boolean('gerar_nfe')->default(false);
            $table->string('nfe_numero')->nullable();
            $table->string('nfe_chave')->nullable();
            $table->enum('nfe_status', ['pendente', 'emitida', 'cancelada'])->nullable();
            $table->timestamps();
            
            $table->index(['credencial_id', 'data_devolucao']);
            $table->index(['venda_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('devolucoes');
    }
};
