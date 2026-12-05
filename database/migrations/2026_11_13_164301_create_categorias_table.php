<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Cria a tabela que organiza os livros por categoria.
     */
  public function up(): void
{
    Schema::create('categorias', function (Blueprint $table) {
        $table->id();
        $table->string('Nome');
        $table->timestamps();
    });
}

    /**
     * Remove a tabela de categorias ao reverter esta migração.
     */
    public function down(): void
    {
        Schema::dropIfExists('categorias');
    }
};
