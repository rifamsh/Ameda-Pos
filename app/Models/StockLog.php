<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockLog extends Model
{
    use HasUuid;

    protected $fillable = [
        'product_id',
        'type', // 'in', 'out', 'broken', 'adjustment'
        'quantity',
        'reason'
    ];

    /**
     * Relasi: Log stok ini mencatat perubahan untuk satu produk tertentu.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
