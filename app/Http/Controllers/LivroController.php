<?php

namespace App\Http\Controllers;

use App\Models\Livro;
use App\Models\Categoria;
use Illuminate\Http\Request;

class LivroController extends Controller
{
    // Lista os livros, aplica pesquisa e ordenação e apresenta uma página de resultados.
    public function index(Request $request)
    {
        // Normaliza o texto pesquisado e garante uma direção de ordenação válida. remove espaços em branco quebras de linha etc
        $pesquisa = trim((string) $request->query('pesquisa', ''));

    $ordem = $request->query('ordem') === 'desc' ? 'desc' : 'asc';

        // Seleciona um livro aleatório para ser apresentado em destaque.
        $destaque = Livro::inRandomOrder()->first();

        // Constrói a consulta dinamicamente, filtra apenas quando existe pesquisa
        // e mantém os parâmetros da pesquisa ao mudar de página.
        $livros = Livro::query()
        ->when($pesquisa !== '', function ($query) use ($pesquisa) {
            $query->where('Titulo', 'like', '%'.$pesquisa.'%');
        })
        ->orderByRaw('LOWER(Titulo) '.$ordem)
        ->paginate(6)
        ->appends($request->query());

        return view('livros.index', [
        'livros' => $livros,
        'pesquisa' => $pesquisa,
        'ordem' => $ordem,
        'destaque' => $destaque,
        ]);
    }

    // Apresenta o formulário de criação com todas as categorias disponíveis.
    public function create()
    {
        $categorias = Categoria::all();

        return view('livros.create', [
            'categorias' => $categorias
        ]);
    }

    // Valida os dados enviados e cria um novo livro na base de dados.
    public function store(Request $request)
    {
        $dados = $request->validate(
            [
                'Titulo' => 'required|string|min:3|max:255',
                'Autor' => 'required|string|min:3|max:255',
                'Descricao' => 'required|string|min:10|max:255',
                'img' => 'required|url|max:255',
                'categoria_id' => 'required|exists:categorias,id',
            ],
            [
                'Titulo.required' => 'O título é obrigatório.',
                'Titulo.min' => 'O título deve ter pelo menos 3 caracteres.',
                'Autor.required' => 'O autor é obrigatório.',
                'Autor.min' => 'O autor deve ter pelo menos 3 caracteres.',
                'Descricao.required' => 'A descrição é obrigatória.',
                'Descricao.min' => 'A descrição deve ter pelo menos 10 caracteres.',
                'Descricao.max' => 'A descrição não pode ultrapassar 255 caracteres.',
                'img.required' => 'O URL da imagem é obrigatório.',
                'img.url' => 'Introduz um URL de imagem válido.',
                'img.max' => 'O URL da imagem não pode ultrapassar 255 caracteres.',
                'categoria_id.required' => 'Seleciona uma categoria.',
                'categoria_id.exists' => 'A categoria selecionada não existe.',
            ]
        );

        // Copia os dados validados para o modelo antes de o guardar.
        $livro = new Livro();

        $livro->Titulo = $dados['Titulo'];
        $livro->Autor = $dados['Autor'];
        $livro->Descricao = $dados['Descricao'];
        $livro->img = $dados['img'];
        $livro->categoria_id = $dados['categoria_id'];

        $livro->save();

        return redirect()->route('livros.index')
            ->with('success', 'Livro criado com sucesso!');
    }

    // Apresenta um livro, a sua categoria e outro livro em destaque.
   public function show($id)
{
    $livro = Livro::findOrFail($id);

    $categoria = $livro->categoria;

    // Exclui o livro atual para não o apresentar novamente em destaque.
    $destaque = Livro::where('id', '!=', $livro->id)
        ->inRandomOrder()
        ->first();

    return view('livros.show', [
        'livro' => $livro,
        'categoria' => $categoria,
        'destaque' => $destaque
    ]);
}

    // Apresenta o formulário de edição com o livro e as categorias.
    public function edit($id)
    {
        $livro = Livro::findOrFail($id);

        $categorias = Categoria::all();

        return view('livros.edit', [
            'livro' => $livro,
            'categorias' => $categorias
        ]);
    }

    // Valida os novos dados e atualiza o livro existente.
    public function update(Request $request, $id)
    {
        $dados = $request->validate(
            [
                'Titulo' => 'required|string|min:3|max:255',
                'Autor' => 'required|string|min:3|max:255',
                'Descricao' => 'required|string|min:10|max:255',
                'img' => $request->input('img') === '/capa-placeholder.svg'
                    ? 'required|in:/capa-placeholder.svg|max:255'
                    : 'required|url|max:255',
                'categoria_id' => 'required|exists:categorias,id',
            ],
            [
                'Titulo.required' => 'O título é obrigatório.',
                'Titulo.min' => 'O título deve ter pelo menos 3 caracteres.',
                'Autor.required' => 'O autor é obrigatório.',
                'Autor.min' => 'O autor deve ter pelo menos 3 caracteres.',
                'Descricao.required' => 'A descrição é obrigatória.',
                'Descricao.min' => 'A descrição deve ter pelo menos 10 caracteres.',
                'Descricao.max' => 'A descrição não pode ultrapassar 255 caracteres.',
                'img.required' => 'O URL da imagem é obrigatório.',
                'img.in' => 'Escolhe uma imagem válida.',
                'img.url' => 'Introduz um URL de imagem válido.',
                'img.max' => 'O URL da imagem não pode ultrapassar 255 caracteres.',
                'categoria_id.required' => 'Seleciona uma categoria.',
                'categoria_id.exists' => 'A categoria selecionada não existe.',
            ]
        );

        // Procura o livro ou termina com uma resposta 404 caso não exista.
        $livro = Livro::findOrFail($id);

        $livro->Titulo = $dados['Titulo'];
        $livro->Autor = $dados['Autor'];
        $livro->Descricao = $dados['Descricao'];
        $livro->img = $dados['img'];
        $livro->categoria_id = $dados['categoria_id'];

        $livro->save();

        return redirect()->route('livros.show', $livro->id)
            ->with('success', 'Livro atualizado com sucesso!');
    }

    // Procura o livro e elimina-o permanentemente.
    public function destroy($id)
    {
        $livro = Livro::findOrFail($id);

        $livro->delete();

        return redirect()->route('livros.index')
            ->with('success', 'Livro eliminado com sucesso!');
    }

}
