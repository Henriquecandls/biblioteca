<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Livro;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    // Listar todas as categorias e escolher um livro para destaque
    public function index()
    {
        $categorias = Categoria::withCount('livros')
            ->orderBy('Nome', 'asc')
            ->paginate(6);

        $destaque = Livro::inRandomOrder()->first();

        return view('categorias.index', [
            'categorias' => $categorias,
            'destaque' => $destaque
        ]);
    }

    // Mostrar formulário de criação
    public function create()
    {
        return view('categorias.create');
    }

    // Guardar nova categoria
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

    // Mostrar detalhes de uma categoria
    public function show(Categoria $categoria)
    {
        $livros = Livro::where('categoria_id', $categoria->id)->get();

        $destaque = Livro::inRandomOrder()->first();

        return view('categorias.show', [
            'categoria' => $categoria,
            'livros' => $livros,
            'destaque' => $destaque
        ]);
    }

    // Mostrar formulário de edição
    public function edit(Categoria $categoria)
    {
        return view('categorias.edit', [
            'categoria' => $categoria
        ]);
    }

    // Atualizar categoria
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

    // Eliminar categoria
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
