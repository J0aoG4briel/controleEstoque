<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Verificar se a coluna existe antes de removê-la
        if (Schema::hasColumn('produtos', 'descricao')) {
            Schema::table('produtos', function (Blueprint $table) {
                $table->dropColumn('descricao');
            });
        }
    }

    public function down(): void
    {
        Schema::table('produtos', function (Blueprint $table) {
            $table->text('descricao')->nullable();
        });
    }
};