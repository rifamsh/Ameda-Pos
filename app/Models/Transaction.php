<?php

namespace App\Models;

use App\Traits\HasUuid; // Import trait
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasUuid; // Gunakan trait

    protected $fillable = [
        'user_id',
        'total_price',
        'cash_amount',
        'transfer_amount',
        'synced_at'
    ];

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }
}
