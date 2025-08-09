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
        // Verifica se a tabela já existe antes de tentar criar
        if (!Schema::hasTable('devolucao_itens')) {
            Schema::create('devolucao_itens', function (Blueprint $table) {
                $table->id();
                $table->foreignId('devolucao_id')->constrained('devolucoes')->onDelete('cascade');
                $table->foreignId('produto_id')->constrained('produtos')->onDelete('cascade');
                $table->unsignedBigInteger('venda_item_id')->nullable();
                $table->integer('quantidade');
                $table->decimal('valor_unitario', 10, 2);
                $table->decimal('valor_total', 10, 2);
                $table->text('motivo_item');
                $table->text('observacoes_item')->nullable();
                $table->boolean('estoque_ajustado')->default(false);
                $table->timestamps();
                
                $table->index(['devolucao_id', 'produto_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Não faz rollback para evitar problemas
    }
};
