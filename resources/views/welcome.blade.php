@extends('layouts.biblioteca')

@section('content')

    <section>
        <h2>Bem-vindo à Biblioteca</h2>

        <p>
            Descobre livros, explora categorias e encontra a tua próxima leitura.
        </p>

        <a href="{{ route('livros.index') }}">
            Explorar livros
        </a>

        <a href="{{ route('categorias.index') }}">
            Ver categorias
        </a>
    </section>

    <hr>

    {{-- Livro aleatório em destaque --}}
    @if ($destaque)

        <section>
            <h2>Livro em destaque</h2>

            <h3>{{ $destaque->Titulo }}</h3>

            <img
                src="{{ $destaque->img }}"
                alt="{{ $destaque->Titulo }}"
                class="imagem-destaque"
            >

            <p>
                <strong>Autor:</strong>
                {{ $destaque->Autor }}
            </p>

            <p>{{ $destaque->Descricao }}</p>

            <a href="{{ route('livros.show', $destaque->id) }}">
                Ver detalhes
            </a>
        </section>

    @else

        <p>Ainda não existem livros disponíveis na biblioteca.</p>

    @endif

    <hr>

    {{-- Últimos livros adicionados --}}
    <section>
        <h2>Livros recentes</h2>

        @if ($livros->count() > 0)

            @foreach ($livros as $livro)

                <article class="cartao">

                    <h3>{{ $livro->Titulo }}</h3>

                    <img
                        src="{{ $livro->img }}"
                        alt="{{ $livro->Titulo }}"
                        class="imagem-livro"
                    >

                    <p>
                        <strong>Autor:</strong>
                        {{ $livro->Autor }}
                    </p>

                    <a href="{{ route('livros.show', $livro->id) }}">
                        Ver detalhes
                    </a>

                </article>

            @endforeach

        @else

            <p>Não existem livros registados.</p>

        @endif

        <a href="{{ route('livros.index') }}">
            Ver todos os livros
        </a>
    </section>

@endsection
