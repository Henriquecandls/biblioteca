<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LivroSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('livros')->insert([
            [
                'Titulo' => 'Titulo do livro',
                'Autor' => 'Nome do autor',
                'Descricao' => 'Descricao do livro',
                'img' => '/capa-placeholder.svg',
                'categoria_id' => 1,
            ],
        ]);
    }
}
