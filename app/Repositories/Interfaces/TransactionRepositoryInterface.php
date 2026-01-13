<?php

namespace App\Repositories\Interfaces;

use App\Models\Transaction;

interface TransactionRepositoryInterface
{
    public function create(array $data);
    public function createDetail(Transaction $transaction, array $details);
    public function getReport($startDate, $endDate);
    public function find($id);
}
