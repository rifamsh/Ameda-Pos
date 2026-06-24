<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasUuid;

    protected $fillable = [
        'category_id',
        'barcode',
        'name',
        'stock',
        'price_retail',
    ];

    public static function generateBarcode(): string
    {
        do {
            $barcode = now()->format('ymd') . str_pad(random_int(0, 99999), 5, '0', STR_PAD_LEFT);
        } while (static::where('barcode', $barcode)->exists());

        return $barcode;
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function stockLogs()
    {
        return $this->hasMany(StockLog::class);
    }
}
