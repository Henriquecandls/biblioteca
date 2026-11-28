@extends('layouts.biblioteca')

@section('content')

    <h1>{{ $livro->Titulo }}</h1>

    <img
        src="{{ $livro->img }}"
        alt="{{ $livro->Titulo }}"
        class="imagem-detalhe"
    >

    <p>
        <strong>Autor:</strong>
        {{ $livro->Autor }}
    </p>

    <p>
        <strong>Descrição:</strong>
    </p>

    <p>{{ $livro->Descricao }}</p>

    <p>
        <strong>Categoria:</strong>
        {{ $categoria->Nome }}
    </p>

    {{-- Apenas administradores podem editar ou eliminar --}}
    @auth
        @if (auth()->user()->admin)

            <div class="acoes acoes-livro">

                <a href="{{ route('livros.edit', $livro->id) }}">
                    <button type="button">
                        Editar Livro
                    </button>
                </a>

                <form
                    method="POST"
                    action="{{ route('livros.destroy', $livro->id) }}"
                    onsubmit="return confirm('Tens a certeza de que pretendes eliminar este livro?');"
                >
                    @csrf
                    @method('DELETE')

                    <button type="submit">
                        Eliminar Livro
                    </button>
                </form>

            </div>

        @endif
    @endauth

    <p>
        <a href="{{ route('livros.index') }}">
            Voltar aos livros
        </a>
    </p>

    <hr>

    {{-- Livro aleatório em destaque --}}
    @if ($destaque)

        <section>
            <h2>Também podes gostar</h2>

            <h3>{{ $destaque->Titulo }}</h3>

            <img
                src="{{ $destaque->img }}"
                alt="{{ $destaque->Titulo }}"
                class="imagem-livro"
            >

            <p>
                <strong>Autor:</strong>
                {{ $destaque->Autor }}
            </p>

            <a href="{{ route('livros.show', $destaque->id) }}">
                Ver este livro
            </a>
        </section>

    @endif

@endsection
