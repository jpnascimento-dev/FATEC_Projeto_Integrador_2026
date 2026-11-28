<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id_favorito
 * @property int $id_usuario
 * @property int $id_produto
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Favorito extends Model
{
    protected $table = 'tbl_favoritos';

    protected $primaryKey = 'id_favorito';

    /** @var list<string> */
    protected $fillable = ['id_usuario', 'id_produto'];

    /**
     * @return BelongsTo<User, $this>
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }

    /**
     * @return BelongsTo<Produto, $this>
     */
    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class, 'id_produto', 'id_produto');
    }
}
