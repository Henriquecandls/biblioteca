
@extends('layouts.biblioteca')

@section('content')

    <h1>Lista de Livros</h1>

    @if (session('success'))
        <p class="mensagem sucesso">
            {{ session('success') }}
        </p>
    @endif

    @if ($destaque)
        <section class="destaque">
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

            <a href="{{ route('livros.show', $destaque->id) }}">
                Ver detalhes do livro em destaque
            </a>
        </section>
    @endif

    {{-- Pesquisa de livros --}}
    <h2>Pesquisar Livros</h2>

    <form method="GET" action="{{ route('livros.index') }}">

        <input
            type="text"
            name="pesquisa"
            placeholder="Pesquisar pelo título..."
            value="{{ $pesquisa ?? '' }}"
        >

        <button type="submit">Pesquisar</button>

        <a href="{{ route('livros.index') }}">
            Limpar pesquisa
        </a>

    </form>

    {{-- Ordenação --}}
    <h2>Ordenar Livros</h2>

    <form method="GET" action="{{ route('livros.index') }}">

        <input
            type="hidden"
            name="pesquisa"
            value="{{ $pesquisa ?? '' }}"
        >

        <button type="submit" name="ordem" value="asc">
            Ordenar A-Z
        </button>

        <button type="submit" name="ordem" value="desc">
            Ordenar Z-A
        </button>

    </form>

    <hr>

    {{-- Listagem de livros --}}
    @if ($livros->count() > 0)

        <div class="grelha">

            @foreach ($livros as $livro)

                <article class="cartao">

                    <h2>{{ $livro->Titulo }}</h2>

                    <img
                        src="{{ $livro->img }}"
                        alt="{{ $livro->Titulo }}"
                        class="imagem-livro"
                    >

                    <p>
                        <strong>Autor:</strong>
                        {{ $livro->Autor }}
                    </p>

                    <p>
                        <strong>Descrição:</strong>
                        {{ $livro->Descricao }}
                    </p>

                    <a href="{{ route('livros.show', $livro->id) }}">
                        Ver detalhes
                    </a>

                </article>

            @endforeach

        </div>

        <div class="paginacao">
            {{ $livros->links() }}
        </div>

    @else

        <p>Não foram encontrados livros.</p>

    @endif

    {{-- Apenas administradores podem adicionar livros --}}
    @auth
        @if (auth()->user()->admin)
            <p>
                <a href="{{ route('livros.create') }}">
                    <button type="button">Adicionar Livro</button>
                </a>
            </p>
        @endif
    @endauth

@endsection
