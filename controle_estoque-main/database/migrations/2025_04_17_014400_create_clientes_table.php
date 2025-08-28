<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();                  
            $table->string('cpf')->unique();
            $table->unsignedBigInteger('produto_id'); 
            $table->integer('quantidade_vendida')->default(1);
            $table->timestamps();           

            $table->foreign('produto_id')   // Chave estrangeira (relacionando com produtos)
                  ->references('id')
                  ->on('produtos')
                  ->onDelete('cascade');   
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};