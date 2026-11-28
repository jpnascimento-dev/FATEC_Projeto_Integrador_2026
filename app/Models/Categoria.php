<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * @property int $id_categoria
 * @property string $nome
 * @property string|null $descricao
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Categoria extends Model
{
    protected $table = 'tbl_categorias';

    protected $primaryKey = 'id_categoria';

    /** @var list<string> */
    protected $fillable = ['nome', 'descricao'];

    /**
     * Produtos desta categoria.
     *
     * @return HasMany<Produto, $this>
     */
    public function produtos(): HasMany
    {
        return $this->hasMany(Produto::class, 'id_categoria', 'id_categoria');
    }
}
