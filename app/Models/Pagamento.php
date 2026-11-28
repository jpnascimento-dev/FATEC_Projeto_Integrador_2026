<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id_pagamento
 * @property int $id_pedido
 * @property string|null $id_transacao
 * @property string $metodo_pagamento
 * @property string $status
 * @property array<string, mixed>|null $payload
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class Pagamento extends Model
{
    protected $table = 'tbl_pagamentos';

    protected $primaryKey = 'id_pagamento';

    /** @var list<string> */
    protected $fillable = [
        'id_pedido',
        'id_transacao',
        'metodo_pagamento',
        'status',
        'payload',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'payload' => 'array',
        ];
    }

    /**
     * @return BelongsTo<Pedido, $this>
     */
    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class, 'id_pedido', 'id_pedido');
    }
}
