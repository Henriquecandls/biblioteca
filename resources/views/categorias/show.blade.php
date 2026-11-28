
@extends('layouts.biblioteca')

@section('content')

    <h1>{{ $categoria->Nome }}</h1>

    @if (session('success'))
        <p class="mensagem sucesso">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p class="mensagem erro">{{ session('error') }}</p>
    @endif

    {{-- Livro aleatório em destaque --}}
    @if ($destaque)
        <section class="destaque">
            <h2>Livro em destaque</h2>

            <h3>{{ $destaque->Titulo }}</h3>

            <img
                src="{{ $destaque->img }}"
                alt="{{ $destaque->Titulo }}"
                class="imagem-destaque"
            >

            <p><strong>Autor:</strong> {{ $destaque->Autor }}</p>

            <a href="{{ route('livros.show', $destaque->id) }}">
                Ver detalhes do livro
            </a>
        </section>
    @endif

    <h2>Livros desta categoria</h2>

    @if ($livros->count() > 0)

        <div class="grelha">
            @foreach ($livros as $livro)

                <article class="cartao">
                    <h3>{{ $livro->Titulo }}</h3>

                    <p>
                        <strong>Autor:</strong>
                        {{ $livro->Autor }}
                    </p>

                    <p>{{ $livro->Descricao }}</p>

                    <img
                        src="{{ $livro->img }}"
                        alt="{{ $livro->Titulo }}"
                        class="imagem-livro"
                    >

                    <p>
                        <a href="{{ route('livros.show', $livro->id) }}">
                            Ver detalhes do livro
                        </a>
                    </p>
                </article>

            @endforeach
        </div>

    @else
        <p>Esta categoria ainda não tem livros associados.</p>
    @endif

    {{-- Apenas administradores podem editar ou eliminar categorias --}}
    @auth
        @if (auth()->user()->admin)

            <div class="acoes">
                <a href="{{ route('categorias.edit', $categoria->id) }}" class="botao">
                    Editar Categoria
                </a>

                <form
                    method="POST"
                    action="{{ route('categorias.destroy', $categoria->id) }}"
                    onsubmit="return confirm('Tens a certeza de que pretendes eliminar esta categoria?');"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="botao eliminar">
                        Eliminar Categoria
                    </button>
                </form>
            </div>

        @endif
    @endauth

    <p>
        <a href="{{ route('categorias.index') }}">
            Voltar às categorias
        </a>
    </p>

@endsection
