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
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('credencial_id')->constrained('credenciais')->onDelete('cascade');
            $table->string('nome');
            $table->string('codigo')->nullable();
            $table->string('codigo_barras')->nullable();
            $table->decimal('preco', 10, 2)->default(0);
            $table->decimal('comissao_percentual', 5, 2)->default(0);
            $table->string('ncm', 8)->nullable();
            $table->string('cfop', 4)->nullable();
            $table->string('unidade', 6)->nullable();
            $table->string('cest', 7)->nullable();
            $table->string('origem', 2)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
