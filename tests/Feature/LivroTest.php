<?php

use App\Models\Categoria;
use App\Models\Livro;
use App\Models\User;

test('livros create page requires authentication', function () {
    $this->get('/livros/create')
        ->assertRedirect('/login');
});

test('authenticated user can add a livro', function () {
    $user = User::factory()->create();

    $categoria = new Categoria();
    $categoria->Nome = 'Ficcao';
    $categoria->save();

    $response = $this
        ->actingAs($user)
        ->post('/livros', [
            'Titulo' => 'Livro de teste',
            'Autor' => 'Autor de teste',
            'Descricao' => 'Uma descricao suficientemente longa.',
            'img' => 'https://example.com/livro.jpg',
            'categoria_id' => $categoria->id,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/livros');

    $this->assertDatabaseHas('livros', [
        'Titulo' => 'Livro de teste',
        'Autor' => 'Autor de teste',
        'categoria_id' => $categoria->id,
    ]);
});

test('authenticated user can retain the local placeholder image when updating a livro', function () {
    $user = User::factory()->create(['admin' => true]);

    $categoria = new Categoria();
    $categoria->Nome = 'Ficcao';
    $categoria->save();

    $livro = new Livro();
    $livro->Titulo = 'Livro para atualizar';
    $livro->Autor = 'Autor de teste';
    $livro->Descricao = 'Uma descricao suficientemente longa.';
    $livro->img = 'https://example.com/livro.jpg';
    $livro->categoria_id = $categoria->id;
    $livro->save();

    $response = $this
        ->actingAs($user)
        ->put('/livros/'.$livro->id, [
            'Titulo' => 'Livro para atualizar',
            'Autor' => 'Autor de teste',
            'Descricao' => 'Uma descricao suficientemente longa.',
            'img' => '/capa-placeholder.svg',
            'categoria_id' => $categoria->id,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/livros/'.$livro->id);

    $this->assertDatabaseHas('livros', [
        'id' => $livro->id,
        'img' => '/capa-placeholder.svg',
    ]);
});

test('authenticated user cannot save an arbitrary relative image path', function () {
    $user = User::factory()->create(['admin' => true]);

    $categoria = new Categoria();
    $categoria->Nome = 'Ficcao';
    $categoria->save();

    $livro = new Livro();
    $livro->Titulo = 'Livro para atualizar';
    $livro->Autor = 'Autor de teste';
    $livro->Descricao = 'Uma descricao suficientemente longa.';
    $livro->img = 'https://example.com/livro.jpg';
    $livro->categoria_id = $categoria->id;
    $livro->save();

    $response = $this
        ->actingAs($user)
        ->put('/livros/'.$livro->id, [
            'Titulo' => 'Livro para atualizar',
            'Autor' => 'Autor de teste',
            'Descricao' => 'Uma descricao suficientemente longa.',
            'img' => '/outra-imagem.svg',
            'categoria_id' => $categoria->id,
        ]);

    $response
        ->assertSessionHasErrors([
            'img' => 'Introduz um URL de imagem válido.',
        ])
        ->assertRedirect();

    $this->assertDatabaseHas('livros', [
        'id' => $livro->id,
        'img' => 'https://example.com/livro.jpg',
    ]);
});

test('authenticated user can remove a livro', function () {
    $user = User::factory()->create();

    $categoria = new Categoria();
    $categoria->Nome = 'Ficcao';
    $categoria->save();

    $livro = new Livro();
    $livro->Titulo = 'Livro para eliminar';
    $livro->Autor = 'Autor';
    $livro->Descricao = 'Descricao do livro';
    $livro->img = 'https://example.com/livro.jpg';
    $livro->categoria_id = $categoria->id;
    $livro->save();

    $response = $this
        ->actingAs($user)
        ->delete('/livros/'.$livro->id);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/livros');

    $this->assertDatabaseMissing('livros', [
        'id' => $livro->id,
    ]);
});

test('public books page displays a randomly selected featured book', function () {
    $categoria = new Categoria();
    $categoria->Nome = 'Ficcao';
    $categoria->save();

    $livro = new Livro();
    $livro->Titulo = 'Livro em destaque';
    $livro->Autor = 'Autor de teste';
    $livro->Descricao = 'Descricao do livro em destaque';
    $livro->img = 'https://example.com/destaque.jpg';
    $livro->categoria_id = $categoria->id;
    $livro->save();

    $this->get('/livros')
        ->assertOk()
        ->assertSeeInOrder(['Livro em destaque', 'Livro em destaque'])
        ->assertSee('Ver detalhes do livro em destaque');
});

test('livros can be ordered from a to z', function () {
    $categoria = new Categoria();
    $categoria->Nome = 'Ficcao';
    $categoria->save();

    foreach (['ZARABA', 'AVATAR2', 'aaaaaaaa'] as $titulo) {
        $livro = new Livro();
        $livro->Titulo = $titulo;
        $livro->Autor = 'Autor';
        $livro->Descricao = 'Descricao do livro';
        $livro->img = 'https://example.com/livro.jpg';
        $livro->categoria_id = $categoria->id;
        $livro->save();
    }

    $this->get('/livros?ordem=asc')
        ->assertOk()
        ->assertSeeInOrder(['aaaaaaaa', 'AVATAR2', 'ZARABA']);
});

test('livros can be ordered from z to a', function () {
    $categoria = new Categoria();
    $categoria->Nome = 'Ficcao';
    $categoria->save();

    foreach (['ZARABA', 'AVATAR2', 'aaaaaaaa'] as $titulo) {
        $livro = new Livro();
        $livro->Titulo = $titulo;
        $livro->Autor = 'Autor';
        $livro->Descricao = 'Descricao do livro';
        $livro->img = 'https://example.com/livro.jpg';
        $livro->categoria_id = $categoria->id;
        $livro->save();
    }

    $this->get('/livros?ordem=desc')
        ->assertOk()
        ->assertSeeInOrder(['ZARABA', 'AVATAR2', 'aaaaaaaa']);
});
