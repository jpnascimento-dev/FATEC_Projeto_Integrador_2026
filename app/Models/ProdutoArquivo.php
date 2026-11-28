<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int $id_pro_arquivo
 * @property int $id_produto
 * @property string $titulo
 * @property string $file_path
 * @property string $tipo
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class ProdutoArquivo extends Model
{
    public const TIPO_PDF = 'pdf';

    public const TIPO_LINK = 'link';

    public const TIPO_VIDEO = 'video';

    public const TIPO_ZIP = 'zip';

    protected $table = 'tbl_produto_arquivos';

    protected $primaryKey = 'id_pro_arquivo';

    /** @var list<string> */
    protected $fillable = ['id_produto', 'titulo', 'file_path', 'tipo'];

    /**
     * @return BelongsTo<Produto, $this>
     */
    public function produto(): BelongsTo
    {
        return $this->belongsTo(Produto::class, 'id_produto', 'id_produto');
    }
}
