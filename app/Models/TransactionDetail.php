<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionDetail extends Model
{
    use HasUuid;

    // Menentukan kolom mana saja yang boleh diisi secara massal
    protected $fillable = [
        'transaction_id',
        'product_id',
        'quantity',
        'price_at_transaction',
        'subtotal'
    ];

    /**
     * Relasi: Detail transaksi ini dimiliki oleh satu transaksi (header).
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Relasi: Detail transaksi ini merujuk ke satu produk.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
