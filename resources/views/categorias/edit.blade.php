
@extends('layouts.biblioteca')

@section('content')

    <h1>Editar Categoria</h1>

    @if ($errors->any())
        <div class="mensagem erro">
            <ul>
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('categorias.update', $categoria->id) }}">

        @csrf
        @method('PUT')

        <div>
            <label for="Nome">Nome da Categoria:</label>

            <input
                type="text"
                id="Nome"
                name="Nome"
                value="{{ old('Nome', $categoria->Nome) }}"
                required
                minlength="3"
                maxlength="255"
            >
        </div>

        <br>

        <button type="submit">Guardar Alterações</button>

        <a href="{{ route('categorias.show', $categoria->id) }}">
            Cancelar
        </a>

    </form>

@endsection
