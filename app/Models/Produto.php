<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id_produto
 * @property int|null $id_categoria
 * @property string $titulo
 * @property string|null $descricao
 * @property string $preco
 * @property string|null $imagem_capa
 * @property Carbon|null $data_liberacao
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read string|null $imagem_url
 */
class Produto extends Model
{
    public const STATUS_RASCUNHO = 'rascunho';

    public const STATUS_PUBLICADO = 'publicado';

    public const STATUS_ARQUIVADO = 'arquivado';

    /** @var list<string> */
    public const STATUS = [
        self::STATUS_RASCUNHO,
        self::STATUS_PUBLICADO,
        self::STATUS_ARQUIVADO,
    ];

    protected $table = 'tbl_produtos';

    protected $primaryKey = 'id_produto';

    /** @var list<string> */
    protected $fillable = [
        'id_categoria',
        'titulo',
        'descricao',
        'preco',
        'imagem_capa',
        'data_liberacao',
        'status',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'preco' => 'decimal:2',
            'data_liberacao' => 'datetime',
        ];
    }

    /**
     * Produtos que a loja pode exibir: publicados e com a data de liberação
     * vazia ou já alcançada.
     *
     * @param  Builder<Produto>  $query
     * @return Builder<Produto>
     */
    public function scopeDisponiveis(Builder $query): Builder
    {
        return $query
            ->where('status', self::STATUS_PUBLICADO)
            ->where(function (Builder $q) {
                $q->whereNull('data_liberacao')
                    ->orWhere('data_liberacao', '<=', now());
            });
    }

    /**
     * URL pública da imagem de capa (null quando o produto não tem imagem).
     *
     * @return Attribute<string|null, never>
     */
    protected function imagemUrl(): Attribute
    {
        return Attribute::get(
            fn (): ?string => $this->imagem_capa
                ? Storage::disk('public')->url($this->imagem_capa)
                : null
        );
    }

    /**
     * @return BelongsTo<Categoria, $this>
     */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }

    /**
     * Materiais entregues após a compra (PDFs, links, vídeos, zips).
     *
     * @return HasMany<ProdutoArquivo, $this>
     */
    public function arquivos(): HasMany
    {
        return $this->hasMany(ProdutoArquivo::class, 'id_produto', 'id_produto');
    }

    /**
     * @return HasMany<Favorito, $this>
     */
    public function favoritos(): HasMany
    {
        return $this->hasMany(Favorito::class, 'id_produto', 'id_produto');
    }

    /**
     * @return HasMany<ItemPedido, $this>
     */
    public function itensPedido(): HasMany
    {
        return $this->hasMany(ItemPedido::class, 'id_produto', 'id_produto');
    }
}
