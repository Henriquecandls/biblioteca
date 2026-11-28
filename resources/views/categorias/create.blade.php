
@extends('layouts.biblioteca')

@section('content')

    <h1>Criar Categoria</h1>

    @if ($errors->any())
        <div class="mensagem erro">
            <ul>
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('categorias.store') }}">

        @csrf

        <div>
            <label for="Nome">Nome da Categoria:</label>

            <input
                type="text"
                id="Nome"
                name="Nome"
                value="{{ old('Nome') }}"
                required
                minlength="3"
                maxlength="255"
            >
        </div>

        <br>

        <button type="submit">Criar Categoria</button>

        <a href="{{ route('categorias.index') }}">
            Cancelar
        </a>

    </form>

@endsection
