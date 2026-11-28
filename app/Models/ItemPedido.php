<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id_item_pedido
 * @property int $id_pedido
 * @property int $id_produto
 * @property string $preco
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class ItemPedido extends Model
{
    protected $table = 'tbl_item_pedido';

    protected $primaryKey = 'id_item_pedido';

    /** @var list<string> */
    protected $fillable = ['id_pedido', 'id_produto', 'preco'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'preco' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<Pedido, $this>
     */
    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class, 'id_pedido', 'id_pedido');
    }

    /**
     * @return BelongsTo<Produto, $this>
     */
    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class, 'id_produto', 'id_produto');
    }
}
