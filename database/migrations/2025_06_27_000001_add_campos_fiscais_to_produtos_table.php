<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('produtos', function (Blueprint $table) {
            if (!Schema::hasColumn('produtos', 'ncm')) {
                $table->string('ncm', 8)->nullable();
            }
            if (!Schema::hasColumn('produtos', 'cfop')) {
                $table->string('cfop', 4)->nullable();
            }
            if (!Schema::hasColumn('produtos', 'unidade')) {
                $table->string('unidade', 6)->nullable();
            }
            if (!Schema::hasColumn('produtos', 'cest')) {
                $table->string('cest', 7)->nullable();
            }
            if (!Schema::hasColumn('produtos', 'origem')) {
                $table->string('origem', 2)->nullable();
            }
        });
    }

    public function down()
    {
        Schema::table('produtos', function (Blueprint $table) {
            if (Schema::hasColumn('produtos', 'ncm')) {
                $table->dropColumn('ncm');
            }
            if (Schema::hasColumn('produtos', 'cfop')) {
                $table->dropColumn('cfop');
            }
            if (Schema::hasColumn('produtos', 'unidade')) {
                $table->dropColumn('unidade');
            }
            if (Schema::hasColumn('produtos', 'cest')) {
                $table->dropColumn('cest');
            }
            if (Schema::hasColumn('produtos', 'origem')) {
                $table->dropColumn('origem');
            }
        });
    }
}; 