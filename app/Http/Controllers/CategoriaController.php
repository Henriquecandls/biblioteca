<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Livro;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    // Lista as categorias com o número de livros associados e escolhe um destaque.
    public function index()
    {
        // O método withCount adiciona à consulta o total de livros de cada categoria.
        $categorias = Categoria::withCount('livros')
            ->orderBy('Nome', 'asc')
            ->paginate(6);

        $destaque = Livro::inRandomOrder()->first();

        return view('categorias.index', [
            'categorias' => $categorias,
            'destaque' => $destaque
        ]);
    }

    // Apresenta o formulário de criação de uma categoria.
    public function create()
    {
        return view('categorias.create');
    }

    // Valida os dados enviados e cria uma categoria.
    public function store(Request $request)
    {
        $dados = $request->validate(
            [
                'Nome' => 'required|string|min:3|max:255',
            ],
            [
                'Nome.required' => 'O nome da categoria é obrigatório.',
                'Nome.min' => 'O nome deve ter pelo menos 3 caracteres.',
                'Nome.max' => 'O nome não pode ultrapassar 255 caracteres.',
            ]
        );

        $categoria = new Categoria();
        $categoria->Nome = $dados['Nome'];
        $categoria->save();

        return redirect()->route('categorias.index')
            ->with('success', 'Categoria criada com sucesso!');
    }

    // Usa o enlace automático do modelo para obter a categoria indicada na rota.
    public function show(Categoria $categoria)
    {
        // Obtém apenas os livros associados a esta categoria.
        $livros = Livro::where('categoria_id', $categoria->id)->get();

        $destaque = Livro::inRandomOrder()->first();

        return view('categorias.show', [
            'categoria' => $categoria,
            'livros' => $livros,
            'destaque' => $destaque
        ]);
    }

    // Apresenta o formulário de edição da categoria selecionada.
    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', [
            'categoria' => $categoria
        ]);
    }

    // Valida os dados enviados e atualiza o modelo fornecido pela rota.
    public function update(Request $request, Categoria $categoria)
    {
        $dados = $request->validate(
            [
                'Nome' => 'required|string|min:3|max:255',
            ],
            [
                'Nome.required' => 'O nome da categoria é obrigatório.',
                'Nome.min' => 'O nome deve ter pelo menos 3 caracteres.',
                'Nome.max' => 'O nome não pode ultrapassar 255 caracteres.',
            ]
        );

        $categoria->Nome = $dados['Nome'];
        $categoria->save();

        return redirect()->route('categorias.show', $categoria)
            ->with('success', 'Categoria atualizada com sucesso!');
    }

    // Só elimina a categoria quando esta não tiver livros associados.
    public function destroy(Categoria $categoria)
    {
        $temLivros = $categoria->livros()->exists();

        if ($temLivros) {
            return redirect()->route('categorias.show', $categoria)
                ->with('error', 'Não é possível eliminar esta categoria porque tem livros associados.');
        }

        $categoria->delete();

        return redirect()->route('categorias.index')
            ->with('success', 'Categoria eliminada com sucesso!');
    }
}
