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

    /**
     * Mengambil data untuk laporan penjualan
     */
    public function getReport($startDate, $endDate)
    {
        return Transaction::with(['details.product', 'user'])
            ->whereBetween('created_at', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59'
            ])
            ->orderBy('created_at', 'desc')
            ->get();
    }
    public function find($id)
    {
        return Transaction::with(['details.product', 'user'])->findOrFail($id);
    }
}
