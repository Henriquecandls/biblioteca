<?php

namespace App\Http\Controllers;

use App\Models\Livro;

class HomeController extends Controller
{
    public function index()
    {
        // Escolher um livro aleatório
        $destaque = Livro::inRandomOrder()->first();

        // Obtém os últimos seis livros adicionados por ordem decrescente de identificação.
        $livros = Livro::orderBy('id', 'desc')->take(6)->get();

        return view('welcome', [
            'destaque' => $destaque,
            'livros' => $livros
        ]);
    }
}
