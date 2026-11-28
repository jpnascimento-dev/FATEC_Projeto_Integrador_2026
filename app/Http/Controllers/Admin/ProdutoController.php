<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProdutoRequest;
use App\Models\Categoria;
use App\Models\Produto;
use App\Models\ProdutoArquivo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * CRUD de produtos da área administrativa (RF06).
 *
 * Capas ficam no disco "public"; materiais (PDF/ZIP/MP4) ficam no disco
 * "local" (privado), para só serem liberados após a compra (RNF04).
 */
class ProdutoController extends Controller
{
    private const CAMPOS = [
        'id_categoria', 'titulo', 'descricao', 'preco', 'data_liberacao', 'status',
    ];

    /**
     * Lista de produtos. Usa a view admin.dashboard (variável $produtos).
     */
    public function index(): View
    {
        $produtos = Produto::query()
            ->with('categoria')
            ->latest('id_produto')
            ->paginate(15);

        return view('admin.dashboard', compact('produtos'));
    }

    /**
     * Tela "Adicionar produto" (variável $categorias para o <select>).
     */
    public function create(): View
    {
        $categorias = Categoria::query()->orderBy('nome')->get();

        return view('admin.produtos.adicionar-produto', compact('categorias'));
    }

    /**
     * Grava o produto (tbl_produtos) e seus materiais (tbl_produto_arquivos).
     */
    public function store(ProdutoRequest $request): RedirectResponse
    {
        $dados = $request->safe()->only(self::CAMPOS);

        if ($request->hasFile('imagem_capa')) {
            $dados['imagem_capa'] = $request->file('imagem_capa')->store('produtos/capas', 'public');
        }

        DB::transaction(function () use ($dados, $request) {
            $produto = Produto::create($dados);
            $this->salvarMateriais($produto, $request);
        });

        return redirect()
            ->route('admin.produtos.create')
            ->with('sucesso', 'Produto cadastrado com sucesso!');
    }

    /**
     * Tela "Editar produto" (variáveis $produto e $categorias).
     */
    public function edit(Produto $produto): View
    {
        $produto->load('arquivos');
        $categorias = Categoria::query()->orderBy('nome')->get();

        return view('admin.produtos.editar-produto', compact('produto', 'categorias'));
    }

    public function update(ProdutoRequest $request, Produto $produto): RedirectResponse
    {
        $dados = $request->safe()->only(self::CAMPOS);
        $capaAntiga = $produto->imagem_capa;

        if ($request->hasFile('imagem_capa')) {
            $dados['imagem_capa'] = $request->file('imagem_capa')->store('produtos/capas', 'public');
        }

        DB::transaction(function () use ($produto, $dados, $request) {
            $produto->update($dados);
            $this->removerMateriais($produto, $request->input('remover_arquivos', []));
            $this->salvarMateriais($produto, $request);
        });

        if ($request->hasFile('imagem_capa') && $capaAntiga) {
            Storage::disk('public')->delete($capaAntiga);
        }

        return redirect()
            ->route('admin.produtos.index')
            ->with('sucesso', 'Produto atualizado com sucesso!');
    }

    /**
     * Exclui o produto. Se ele já foi vendido, o banco impede a exclusão
     * (FK RESTRICT em tbl_item_pedido); nesse caso apenas arquivamos.
     */
    public function destroy(Produto $produto): RedirectResponse
    {
        if ($produto->itensPedido()->exists()) {
            $produto->update(['status' => Produto::STATUS_ARQUIVADO]);

            return redirect()
                ->route('admin.produtos.index')
                ->with('sucesso', 'Este produto já possui vendas, então foi arquivado em vez de excluído.');
        }

        $arquivos = $produto->arquivos()->get();
        $capa = $produto->imagem_capa;

        $produto->delete(); // os materiais são apagados do banco em cascata

        foreach ($arquivos as $arquivo) {
            if ($arquivo->tipo !== ProdutoArquivo::TIPO_LINK) {
                Storage::disk('local')->delete($arquivo->file_path);
            }
        }
        if ($capa) {
            Storage::disk('public')->delete($capa);
        }

        return redirect()
            ->route('admin.produtos.index')
            ->with('sucesso', 'Produto excluído com sucesso!');
    }

    /**
     * Cria os registros de tbl_produto_arquivos a partir dos uploads e links.
     */
    private function salvarMateriais(Produto $produto, ProdutoRequest $request): void
    {
        /** @var array<int, UploadedFile> $uploads */
        $uploads = $request->file('arquivos', []);

        foreach ($uploads as $upload) {
            $produto->arquivos()->create([
                'titulo' => pathinfo($upload->getClientOriginalName(), PATHINFO_FILENAME),
                'file_path' => $upload->store('produtos/arquivos', 'local'),
                'tipo' => $this->tipoPorExtensao($upload),
            ]);
        }

        /** @var array<int, array{titulo?: string|null, url?: string|null}> $links */
        $links = $request->input('links', []);

        foreach ($links as $link) {
            if (empty($link['url'])) {
                continue;
            }

            $produto->arquivos()->create([
                'titulo' => $link['titulo'] ?: 'Link de acesso',
                'file_path' => $link['url'],
                'tipo' => ProdutoArquivo::TIPO_LINK,
            ]);
        }
    }

    /**
     * Remove materiais (só os que pertencem a este produto) e seus arquivos.
     *
     * @param  array<int, int|string>  $ids
     */
    private function removerMateriais(Produto $produto, array $ids): void
    {
        if ($ids === []) {
            return;
        }

        $arquivos = $produto->arquivos()->whereIn('id_pro_arquivo', $ids)->get();

        foreach ($arquivos as $arquivo) {
            if ($arquivo->tipo !== ProdutoArquivo::TIPO_LINK) {
                Storage::disk('local')->delete($arquivo->file_path);
            }
            $arquivo->delete();
        }
    }

    private function tipoPorExtensao(UploadedFile $arquivo): string
    {
        return match (strtolower($arquivo->getClientOriginalExtension())) {
            'pdf' => ProdutoArquivo::TIPO_PDF,
            'mp4' => ProdutoArquivo::TIPO_VIDEO,
            default => ProdutoArquivo::TIPO_ZIP,
        };
    }
}
