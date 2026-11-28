@extends('layouts.biblioteca')

@section('content')

    <h1>Contactos</h1>

    <p>
        Tens alguma dúvida ou sugestão?
        Envia-nos uma mensagem através do formulário.
    </p>

    @if (session('success'))
        <p class="mensagem sucesso">
            {{ session('success') }}
        </p>
    @endif

    @if ($errors->any())
        <div class="mensagem erro">
            <p>Existem erros no formulário:</p>

            <ul>
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('contacto.enviar') }}">

        @csrf

        <label for="nome">Nome</label>

        <input
            type="text"
            id="nome"
            name="nome"
            value="{{ old('nome') }}"
            placeholder="O teu nome"
            required
        >

        <label for="email">Email</label>

        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="O teu email"
            required
        >

        <label for="assunto">Assunto</label>

        <input
            type="text"
            id="assunto"
            name="assunto"
            value="{{ old('assunto') }}"
            placeholder="Assunto da mensagem"
            required
        >

        <label for="mensagem">Mensagem</label>

        <textarea
            id="mensagem"
            name="mensagem"
            placeholder="Escreve aqui a tua mensagem..."
            required
        >{{ old('mensagem') }}</textarea>

        <button type="submit">
            Enviar mensagem
        </button>

    </form>

    <hr>

    <h2>Contacto direto</h2>

    <address>
        Email:
        <a href="mailto:{{ config('services.contact.email') }}">
            {{ config('services.contact.email') }}
        </a>
    </address>
@endsection
