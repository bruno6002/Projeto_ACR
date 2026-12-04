<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\Request;

class LojaController extends Controller
{
    public function index(Request $request)
    {
        $categorias = Categoria::orderBy('nome')->get();

        $query = Produto::with('categoria')->latest();

        if ($request->filled('categoria')) {
            $query->whereHas('categoria', function ($q) use ($request) {
                $q->where('slug', $request->string('categoria'));
            });
        }

        if ($request->filled('pesquisa')) {
            $termo = '%' . $request->string('pesquisa') . '%';
            $query->where(function ($q) use ($termo) {
                $q->where('nome', 'like', $termo)
                  ->orWhere('descricao', 'like', $termo);
            });
        }

        $produtos = $query->paginate(9)->withQueryString();

        return view('loja.index', compact('categorias', 'produtos'));
    }

    public function show(Produto $produto)
    {
        $produto->load('categoria');

        return view('produtos.show', compact('produto'));
    }
}