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
    Schema::create('livros', function (Blueprint $table) {
        $table->id();
        $table->string('Titulo');
        $table->string('Autor');
        $table->string('Descricao');
        $table->string('img');
        $table->unsignedBigInteger('categoria_id');

        $table->foreign('categoria_id')->references('id')->on('categorias');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('livros');
    }
};
