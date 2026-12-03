<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LivroController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ContactoController;
use Illuminate\Support\Facades\Route;

// Página inicial pública.
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Painel exigindo utilizador autenticado e email confirmado.
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Agrupa as rotas que exigem uma sessão iniciada.
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// Rotas exclusivas de administradores
Route::middleware(['auth', 'admin'])->group(function () {

    // Livros
    Route::get('/livros/create', [LivroController::class, 'create'])
        ->name('livros.create');

    Route::post('/livros', [LivroController::class, 'store'])
        ->name('livros.store');

    Route::get('/livros/{id}/edit', [LivroController::class, 'edit'])
        ->whereNumber('id')
        ->name('livros.edit');

    Route::put('/livros/{id}', [LivroController::class, 'update'])
        ->whereNumber('id')
        ->name('livros.update');

    Route::delete('/livros/{id}', [LivroController::class, 'destroy'])
        ->whereNumber('id')
        ->name('livros.destroy');

    // Categorias
    Route::get('/categorias/create', [CategoriaController::class, 'create'])
        ->name('categorias.create');

    Route::post('/categorias', [CategoriaController::class, 'store'])
        ->name('categorias.store');

    Route::get('/categorias/{categoria}/edit', [CategoriaController::class, 'edit'])
        ->whereNumber('categoria')
        ->name('categorias.edit');

    Route::put('/categorias/{categoria}', [CategoriaController::class, 'update'])
        ->whereNumber('categoria')
        ->name('categorias.update');

    Route::delete('/categorias/{categoria}', [CategoriaController::class, 'destroy'])
        ->whereNumber('categoria')
        ->name('categorias.destroy');
});

// Rotas públicas dos livros
Route::get('/livros', [LivroController::class, 'index'])
    ->name('livros.index');

Route::get('/livros/{id}', [LivroController::class, 'show'])
    ->whereNumber('id')
    ->name('livros.show');

// Rotas públicas das categorias
Route::get('/categorias', [CategoriaController::class, 'index'])
    ->name('categorias.index');

Route::get('/categorias/{categoria}', [CategoriaController::class, 'show'])
    ->whereNumber('categoria')
    ->name('categorias.show');

Route::get('/contacto', [ContactoController::class, 'index'])
    ->name('contacto');

Route::post('/contacto', [ContactoController::class, 'enviar'])
    ->name('contacto.enviar');

// Autenticação Breeze
require __DIR__.'/auth.php';
