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
        Schema::table('vendas', function (Blueprint $table) {
            $table->boolean('nfe_emitida')->default(false)->after('data_validade_orcamento');
            $table->string('nfe_chave')->nullable()->after('nfe_emitida');
            $table->text('nfe_protocolo')->nullable()->after('nfe_chave');
            $table->integer('nfe_ambiente')->default(2)->after('nfe_protocolo'); // 1=Produção, 2=Homologação
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendas', function (Blueprint $table) {
            $table->dropColumn(['nfe_emitida', 'nfe_chave', 'nfe_protocolo', 'nfe_ambiente']);
        });
    }
};
