<?php

namespace App\Repositories\Eloquent;

use App\Models\Transaction;
use App\Repositories\Interfaces\TransactionRepositoryInterface;

class TransactionRepository implements TransactionRepositoryInterface
{
    public function create(array $data)
    {
        // Menyimpan header transaksi
        return Transaction::create($data);
    }

    public function createDetail(Transaction $transaction, array $details)
    {
        // Menyimpan detail transaksi (bulk insert)
        return $transaction->details()->createMany($details);
    }
}
