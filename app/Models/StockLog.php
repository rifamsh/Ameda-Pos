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


    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
