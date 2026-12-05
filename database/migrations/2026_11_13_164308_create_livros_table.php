<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cria a tabela que guarda os livros e as respetivas categorias.
     */

public function up(): void
{
    Schema::create('livros', function (Blueprint $table) {
        $table->id();
        $table->string('Titulo');
        $table->string('Autor');
        $table->string('Descricao');
        $table->string('img');
        $table->unsignedBigInteger('categoria_id');

        // Liga cada livro à categoria correspondente.
        $table->foreign('categoria_id')->references('id')->on('categorias');
    });
}

    /**
     * Remove a tabela de livros ao reverter esta migração.
     */
    public function down(): void
    {
        Schema::dropIfExists('livros');
    }
};
