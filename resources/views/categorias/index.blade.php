
@extends('layouts.biblioteca')

@section('content')

    <h1>Lista de Categorias</h1>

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

    {{-- Apenas administradores podem criar categorias --}}
    @auth
        @if (auth()->user()->admin)
            <p>
                <a href="{{ route('categorias.create') }}" class="botao">
                    Criar Categoria
                </a>
            </p>
        @endif
    @endauth

    <div class="grelha">
        @forelse ($categorias as $categoria)

            <article class="cartao">
                <h2>{{ $categoria->Nome }}</h2>

                <p>
                    <strong>Quantidade de livros:</strong>
                    {{ $categoria->livros_count }}
                </p>

                <a href="{{ route('categorias.show', $categoria->id) }}">
                    Ver detalhes
                </a>
            </article>

        @empty
            <p>Ainda não existem categorias registadas.</p>
        @endforelse
    </div>

    @if ($categorias->hasPages())
        <div class="paginacao">
            {{ $categorias->links() }}
        </div>
    @endif

@endsection
