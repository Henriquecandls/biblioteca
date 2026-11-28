<?php

use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mime\Email;

it('shows the public contact email', function () {
    $this->get('/contacto')
        ->assertOk()
        ->assertSee('name="nome"', false)
        ->assertSee('name="email"', false)
        ->assertSee('name="assunto"', false)
        ->assertSee('name="mensagem"', false)
        ->assertSee('Contactos')
        ->assertSee('admin@biblioteca.pt')
        ->assertSee('mailto:admin@biblioteca.pt');
});

it('validates required fields before sending a contact email', function () {
    $this->from(route('contacto'))
        ->post(route('contacto.enviar'), [])
        ->assertRedirect(route('contacto'))
        ->assertSessionHasErrors([
            'nome' => 'O nome é obrigatório.',
            'email' => 'O email é obrigatório.',
            'assunto' => 'O assunto é obrigatório.',
            'mensagem' => 'A mensagem é obrigatória.',
        ]);
});

it('sends a validated contact message to the configured email', function () {
    config(['services.contact.email' => 'contacto@biblioteca.pt']);

    $sentBody = '';
    $sentMessage = null;

    // MailFake does not record messages sent through Mail::raw.
    Mail::shouldReceive('raw')
        ->once()
        ->withArgs(function (string $body, callable $configureMessage) use (&$sentBody, &$sentMessage): bool {
            $sentBody = $body;
            $sentMessage = new Message(new Email());
            $configureMessage($sentMessage);

            return true;
        });

    $this->post(route('contacto.enviar'), [
        'nome' => 'Ana Silva',
        'email' => 'ana@example.com',
        'assunto' => 'Sugestão',
        'mensagem' => 'Gostava de sugerir mais livros.',
    ])
        ->assertRedirect(route('contacto'))
        ->assertSessionHas('success', 'A tua mensagem foi enviada com sucesso!');

    expect($sentBody)
        ->toContain('Nome: Ana Silva')
        ->toContain('Email: ana@example.com')
        ->toContain('Assunto: Sugestão')
        ->toContain('Mensagem:');

    expect($sentMessage)->toBeInstanceOf(Message::class);
    expect($sentMessage->getSymfonyMessage()->getTo()[0]->getAddress())
        ->toBe('contacto@biblioteca.pt');
    expect($sentMessage->getSymfonyMessage()->getReplyTo()[0]->getAddress())
        ->toBe('ana@example.com');
    expect($sentMessage->getSymfonyMessage()->getSubject())
        ->toBe('Contacto da Biblioteca: Sugestão');
});
