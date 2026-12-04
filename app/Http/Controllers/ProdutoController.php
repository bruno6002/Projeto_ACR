<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    public function show(Produto $produto)
    {
        $produto->load('categoria');
        return view('produtos.show', compact('produto'));
    }

    public function index()
    {
        $produtos = Produto::with('categoria')->latest()->get();
        return view('admin.produtos.index', compact('produtos'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nome')->get();
        return view('admin.produtos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:150'],
            'preco' => ['required', 'numeric', 'min:0'],
            'tamanho' => ['required', 'string', 'max:20'],
            'cor' => ['required', 'string', 'max:50'],
            'stock' => ['required', 'integer', 'min:0'],
            'descricao' => ['required', 'string', 'max:1000'],
            'imagem' => ['nullable', 'string', 'max:2000'],
            'categoria_id' => ['required', 'exists:categorias,id'],
        ]);

        Produto::create($dados);

        return redirect()->route('admin.produtos.index')
            ->with('sucesso', 'Produto criado com sucesso!');
    }

    public function edit(Produto $produto)
    {
        $categorias = Categoria::orderBy('nome')->get();
        return view('admin.produtos.edit', compact('produto', 'categorias'));
    }

    public function update(Request $request, Produto $produto)
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:150'],
            'preco' => ['required', 'numeric', 'min:0'],
            'tamanho' => ['required', 'string', 'max:20'],
            'cor' => ['required', 'string', 'max:50'],
            'stock' => ['required', 'integer', 'min:0'],
            'descricao' => ['required', 'string', 'max:1000'],
            'imagem' => ['nullable', 'string', 'max:2000'],
            'categoria_id' => ['required', 'exists:categorias,id'],
        ]);

        $produto->update($dados);

        return redirect()->route('admin.produtos.index')
            ->with('sucesso', 'Produto atualizado com sucesso!');
    }

    public function destroy(Produto $produto)
    {
        $produto->delete();

        return redirect()->route('admin.produtos.index')
            ->with('sucesso', 'Produto removido com sucesso!');
    }
}