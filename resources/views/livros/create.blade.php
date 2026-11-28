
@extends('layouts.biblioteca')

@section('content')

    <h1>Criar Livro</h1>

    <form method="POST" action="{{ route('livros.store') }}">
        @csrf

        <label for="Titulo">Título</label>
        <input type="text" name="Titulo" id="Titulo"
               value="{{ old('Titulo') }}" required>
        @error('Titulo')
            <p>{{ $message }}</p>
        @enderror

        <label for="Autor">Autor</label>
        <input type="text" name="Autor" id="Autor"
               value="{{ old('Autor') }}" required>
        @error('Autor')
            <p>{{ $message }}</p>
        @enderror

        <label for="Descricao">Descrição</label>
        <textarea name="Descricao" id="Descricao" required>{{ old('Descricao') }}</textarea>
        @error('Descricao')
            <p>{{ $message }}</p>
        @enderror

        <label>Imagem do livro</label>

        <input type="hidden" name="img" id="img"
               value="{{ old('img') }}">

        <button type="button"
                id="upload_widget"
                data-cloud-name="{{ config('services.cloudinary.cloud_name') }}"
                data-upload-preset="{{ config('services.cloudinary.upload_preset') }}">
            Escolher imagem
        </button>

        <div id="image_preview">
            @if(old('img'))
                <img src="{{ old('img') }}" alt="Pré-visualização"
                     class="imagem-preview">
            @endif
        </div>

        <p id="upload_status"></p>

        @error('img')
            <p>{{ $message }}</p>
        @enderror

        <label for="categoria_id">Categoria</label>
        <select name="categoria_id" id="categoria_id" required>
            <option value="">Selecionar categoria</option>

            @foreach ($categorias as $categoria)
                <option value="{{ $categoria->id }}"
                    {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                    {{ $categoria->Nome }}
                </option>
            @endforeach
        </select>

        @error('categoria_id')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Guardar Livro</button>
        <a href="{{ route('livros.index') }}">Cancelar</a>

    </form>

@endsection

@push('scripts')
    <script src="{{ asset('js/biblioteca.js') }}"></script>
@endpush
