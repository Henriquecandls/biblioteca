
@extends('layouts.biblioteca')

@section('content')

    <h1>Editar Livro</h1>

    <form method="POST" action="{{ route('livros.update', $livro->id) }}">
        @csrf
        @method('PUT')

        <label for="Titulo">Título</label>
        <input
            type="text"
            name="Titulo"
            id="Titulo"
            value="{{ old('Titulo', $livro->Titulo) }}"
            required
        >
        @error('Titulo')
            <p>{{ $message }}</p>
        @enderror

        <label for="Autor">Autor</label>
        <input
            type="text"
            name="Autor"
            id="Autor"
            value="{{ old('Autor', $livro->Autor) }}"
            required
        >
        @error('Autor')
            <p>{{ $message }}</p>
        @enderror

        <label for="Descricao">Descrição</label>
        <textarea name="Descricao" id="Descricao" required>{{ old('Descricao', $livro->Descricao) }}</textarea>
        @error('Descricao')
            <p>{{ $message }}</p>
        @enderror

        <label for="img">URL da imagem</label>
        <input
            type="text"
            name="img"
            id="img"
            value="{{ old('img', $livro->img) }}"
            required
        >

        <button
            type="button"
            id="upload_widget"
            data-cloud-name="{{ config('services.cloudinary.cloud_name') }}"
            data-upload-preset="{{ config('services.cloudinary.upload_preset') }}"
        >
            Escolher imagem na Cloudinary
        </button>

        <div id="image_preview">
            @if (old('img', $livro->img))
                <img
                    src="{{ old('img', $livro->img) }}"
                    alt="Pré-visualização do livro"
                    class="imagem-preview"
                >
            @endif
        </div>

        <p id="upload_status"></p>

        @error('img')
            <p>{{ $message }}</p>
        @enderror

        <label for="categoria_id">Categoria</label>
        <select name="categoria_id" id="categoria_id" required>

            @foreach ($categorias as $categoria)
                <option
                    value="{{ $categoria->id }}"
                    {{ old('categoria_id', $livro->categoria_id) == $categoria->id ? 'selected' : '' }}
                >
                    {{ $categoria->Nome }}
                </option>
            @endforeach

        </select>

        @error('categoria_id')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Guardar Alterações</button>

        <a href="{{ route('livros.show', $livro->id) }}">
            Cancelar
        </a>

    </form>

@endsection

@push('scripts')
    <script src="{{ asset('js/biblioteca.js') }}"></script>
@endpush
