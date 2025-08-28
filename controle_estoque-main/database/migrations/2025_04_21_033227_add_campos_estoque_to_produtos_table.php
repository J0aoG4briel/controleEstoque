<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produtos', function (Blueprint $table) {
            $table->integer('quantidade')->default(0);
            $table->string('unidade')->default('un'); // Ex: un, kg, l, etc.
            $table->integer('estoque_minimo')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('produtos', function (Blueprint $table) {
            $table->dropColumn(['quantidade', 'unidade', 'estoque_minimo']);
        });
    }
};
