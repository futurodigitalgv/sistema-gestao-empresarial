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
        Schema::table('ordem_servicos', function (Blueprint $table) {
            // Adicionar credencial_id se não existir
            if (!Schema::hasColumn('ordem_servicos', 'credencial_id')) {
                $table->foreignId('credencial_id')->nullable()->constrained('credenciais')->onDelete('cascade');
            }
            
            // Adicionar campos de NFe se não existirem
            if (!Schema::hasColumn('ordem_servicos', 'gerar_nfe')) {
                $table->boolean('gerar_nfe')->default(false);
            }
            if (!Schema::hasColumn('ordem_servicos', 'nfe_emitida')) {
                $table->boolean('nfe_emitida')->default(false);
            }
            
            // Campos para pagamento
            $table->string('tipo_pagamento')->nullable(); // dinheiro, pix, cartao_credito, cartao_debito, boleto
            $table->integer('parcelas')->nullable(); // 1 a 12
            $table->decimal('juros_percentual', 5, 2)->nullable();
            $table->integer('melhor_dia_vencimento')->nullable(); // 1 a 28
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ordem_servicos', function (Blueprint $table) {
            $table->dropForeign(['credencial_id']);
            $table->dropColumn([
                'credencial_id',
                'gerar_nfe',
                'nfe_emitida',
                'tipo_pagamento',
                'parcelas',
                'juros_percentual',
                'melhor_dia_vencimento'
            ]);
        });
    }
};
