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
        // Esta migration não faz nada, apenas marca como executada
        // A tabela devolucao_itens já existe no banco de dados
        // mas o Laravel não reconhece que foi criada
        
        // Verificar se a tabela existe e tem a estrutura correta
        if (Schema::hasTable('devolucao_itens')) {
            // A tabela já existe, não fazer nada
            return;
        }
        
        // Se por algum motivo a tabela não existir, criar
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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Não fazer nada no down
    }
};
