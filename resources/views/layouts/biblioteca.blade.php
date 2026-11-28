<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Biblioteca</title>
    <link rel="stylesheet" href="{{ asset('css/biblioteca.css') }}">

</head>

<body>

    <header>

        <h1>
            <a href="{{ route('home') }}">Biblioteca</a>
        </h1>

        {{-- Menu de navegação --}}
        <nav>

            <a href="{{ route('home') }}">
                Início
            </a>

            <a href="{{ route('livros.index') }}">
                Livros
            </a>

            <a href="{{ route('categorias.index') }}">
                Categorias
            </a>

            <a href="{{ route('contacto') }}">
                Contacto
            </a>

            @auth

                <a href="{{ route('dashboard') }}">
                    Painel de Controlo
                </a>

                {{-- Ligações exclusivas do administrador --}}
                @if (Auth::user()->admin)

                    <a href="{{ route('livros.create') }}">
                        Adicionar Livro
                    </a>

                    <a href="{{ route('categorias.create') }}">
                        Adicionar Categoria
                    </a>

                @endif

            @endauth

        </nav>

        {{-- Utilizador não autenticado --}}
        @guest

            <a href="{{ route('login') }}">
                Entrar
            </a>

            <a href="{{ route('register') }}">
                Registar
            </a>

        @endguest

        {{-- Utilizador autenticado --}}
        @auth

            <span>
                Bem-vindo, {{ Auth::user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">

                @csrf

                <button type="submit">
                    Sair
                </button>

            </form>

        @endauth

    </header>

    {{-- Conteúdo das páginas --}}
    <div id="content">

        @yield('content')

    </div>

    <footer>

        <p>Biblioteca &copy; 2026</p>

    </footer>

    {{-- Cloudinary --}}
    <script
        src="https://upload-widget.cloudinary.com/global/all.js"
        type="text/javascript">
    </script>

    @stack('scripts')

</body>
</html>
