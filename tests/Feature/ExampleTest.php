<?php

it('returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

it('generates secure asset URLs behind the Render proxy', function () {
    $response = $this
        ->withHeaders(['X-Forwarded-Proto' => 'https'])
        ->get('/');

    $response
        ->assertOk()
        ->assertSee('https://localhost:8000/css/biblioteca.css');
});
