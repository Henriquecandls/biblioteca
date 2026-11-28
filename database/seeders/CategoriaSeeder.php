<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categorias')->insert([
            [
                'Nome' => 'Categoria 1',
            ],
            [
                'Nome' => 'Categoria 2',
            ],
        ]);
    }
}
