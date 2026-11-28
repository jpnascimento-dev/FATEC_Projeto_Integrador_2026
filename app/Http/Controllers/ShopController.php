<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    /**
     * Tela de Shopping: lista os produtos disponíveis para compra.
     *
     * Filtros opcionais por query string: ?categoria={id_categoria}&busca={texto}
     * Variáveis da view: $produtos (paginado), $categorias, $categoriaAtual, $busca
     */
    public function index(Request $request): View
    {
        $categoriaAtual = $request->integer('categoria') ?: null;
        $busca = trim((string) $request->query('busca', ''));

        $produtos = Produto::query()
            ->disponiveis()
            ->with('categoria')
            ->when($categoriaAtual, fn ($q) => $q->where('id_categoria', $categoriaAtual))
            ->when($busca !== '', fn ($q) => $q->where('titulo', 'like', "%{$busca}%"))
            ->latest('id_produto')
            ->paginate(12)
            ->withQueryString();

        $categorias = Categoria::query()->orderBy('nome')->get();

        return view('shop', compact('produtos', 'categorias', 'categoriaAtual', 'busca'));
    }
}
