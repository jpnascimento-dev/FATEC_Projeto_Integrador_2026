<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

/**
 * @property int $id_pedido
 * @property int $id_usuario
 * @property string $valor_total
 * @property string $status
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Pedido extends Model
{
    public const STATUS_PENDENTE = 'pendente';

    public const STATUS_PAGO = 'pago';

    public const STATUS_CANCELADO = 'cancelado';

    public const STATUS_REEMBOLSADO = 'reembolsado';

    protected $table = 'tbl_pedidos';

    protected $primaryKey = 'id_pedido';

    /** @var list<string> */
    protected $fillable = ['id_usuario', 'valor_total', 'status'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'valor_total' => 'decimal:2',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }

    /**
     * @return HasMany<ItemPedido, $this>
     */
    public function itens(): HasMany
    {
        return $this->hasMany(ItemPedido::class, 'id_pedido', 'id_pedido');
    }

    /**
     * Produtos do pedido (N:N via tbl_item_pedido), com o preço pago no pivô.
     *
     * @return BelongsToMany<Produto, $this>
     */
    public function produtos(): BelongsToMany
    {
        return $this->belongsToMany(
            Produto::class,
            'tbl_item_pedido',
            'id_pedido',
            'id_produto',
            'id_pedido',
            'id_produto'
        )->withPivot('preco')->withTimestamps();
    }

    /**
     * @return HasOne<Pagamento, $this>
     */
    public function pagamento(): HasOne
    {
        return $this->hasOne(Pagamento::class, 'id_pedido', 'id_pedido');
    }
}
