<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ordem_servicos', function (Blueprint $table) {
            $table->foreignId('credencial_id')->nullable()->after('id')->constrained('credenciais')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('ordem_servicos', function (Blueprint $table) {
            $table->dropForeign(['credencial_id']);
            $table->dropColumn('credencial_id');
        });
    }
}; 