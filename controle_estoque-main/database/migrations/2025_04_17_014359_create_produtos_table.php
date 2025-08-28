<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();               
            $table->string('nome');     // Nome do produto
            $table->timestamps();       // Colunas created_at e updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};