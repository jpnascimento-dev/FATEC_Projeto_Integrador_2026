# Guia rápido: Models, Controllers e rotas

## Como rodar (primeira vez)

```bash
php artisan migrate:fresh --seed      # recria o banco e popula dados de teste
php artisan storage:link              # necessário para as capas dos produtos aparecerem
```

Em `.env` (e `config/app.php`) recomenda-se `APP_TIMEZONE=America/Sao_Paulo`, senão a
"Data de liberação" é interpretada em UTC (3 h de diferença).

Logins criados pelo seeder (senha `password`):
- Admin: `admin@fairyteacher.test`
- Cliente: `cliente@fairyteacher.test`

## Rotas

| Rota | Nome | Quem acessa | Controller | View |
|---|---|---|---|---|
| `GET /shop` | `shop` | qualquer pessoa | `ShopController@index` | `shop` |
| `GET /admin/produtos` | `admin.produtos.index` | admin | `Admin\ProdutoController@index` | `admin.dashboard` |
| `GET /admin/produtos/create` | `admin.produtos.create` | admin | `create` | `admin.produtos.adicionar-produto` |
| `POST /admin/produtos` | `admin.produtos.store` | admin | `store` | (redireciona) |
| `GET /admin/produtos/{produto}/edit` | `admin.produtos.edit` | admin | `edit` | `admin.produtos.editar-produto` |
| `PUT /admin/produtos/{produto}` | `admin.produtos.update` | admin | `update` | (redireciona) |
| `DELETE /admin/produtos/{produto}` | `admin.produtos.destroy` | admin | `destroy` | (redireciona) |

## Contrato para as telas

### Shopping (`resources/views/shop.blade.php`)
Variáveis: `$produtos` (paginado; use `$produtos->links()`), `$categorias`, `$categoriaAtual`, `$busca`.
Em cada produto: `titulo`, `descricao`, `preco`, `imagem_url` (pode ser `null`, tenha uma imagem padrão),
`categoria?->nome`. Filtros por query string: `?categoria=ID&busca=texto`.
Preço formatado: `R$ {{ number_format($produto->preco, 2, ',', '.') }}`.
Só aparecem produtos `publicado` cujo `data_liberacao` seja vazio ou já tenha passado.

### Adicionar produto (`admin/produtos/adicionar-produto.blade.php`)
`<form method="POST" action="{{ route('admin.produtos.store') }}" enctype="multipart/form-data">` com `@csrf`.

| name | obrigatório | observação |
|---|---|---|
| `titulo` | sim | |
| `preco` | sim | aceita `29,90` ou `29.90` |
| `descricao` | não | |
| `id_categoria` | não | `<select>` com `$categorias` (`id_categoria`, `nome`) |
| `imagem_capa` | não | imagem até 2 MB |
| `data_liberacao` | não | `<input type="datetime-local">` |
| `status` | não | `rascunho` (padrão), `publicado` ou `arquivado` |
| `arquivos[]` | não | PDF, ZIP ou MP4, até 50 MB cada (`multiple`) |
| `links[0][titulo]`, `links[0][url]` | não | repita com índices 1, 2... para mais links |

Mensagens: sucesso em `session('sucesso')`; erros com `@error('campo')` / `$errors`; use `old('campo')`.

### Editar produto
Mesmos campos, `@method('PUT')`, action `route('admin.produtos.update', $produto)`.
Variáveis: `$produto` (com `arquivos`) e `$categorias`. Para remover materiais, envie
`remover_arquivos[]` com os `id_pro_arquivo`.

### Excluir produto
`@method('DELETE')` para `route('admin.produtos.destroy', $produto)`. Se o produto já tiver vendas
ele é arquivado em vez de excluído (o banco usa `RESTRICT` em `tbl_item_pedido`).

## Models

`Categoria`, `Produto`, `ProdutoArquivo`, `Favorito`, `Pedido`, `ItemPedido`, `Pagamento` (uma por tabela
`tbl_*`) e relacionamentos em `User` (`favoritos()`, `pedidos()`, `isAdmin()`).
Todas usam chaves primárias personalizadas (`id_produto`, `id_categoria`...), já configuradas em `$primaryKey`.
