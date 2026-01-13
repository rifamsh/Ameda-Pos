<?php

namespace App\Services;

use App\Repositories\Interfaces\TransactionRepositoryInterface;

class ReportService
{
    protected $transactionRepo;

    public function __construct(TransactionRepositoryInterface $transactionRepo)
    {
        $this->transactionRepo = $transactionRepo;
    }

    public function getDailyReport($startDate, $endDate)
    {
        $transactions = $this->transactionRepo->getReport($startDate, $endDate);

        return [
            'period' => [
                'start' => $startDate,
                'end' => $endDate
            ],
            'summary' => [
                'total_transactions' => $transactions->count(),
                'total_revenue' => $transactions->sum('total_price'),
                'total_cash' => $transactions->sum('cash_amount'),
                'total_transfer' => $transactions->sum('transfer_amount'),
            ],
            'transactions' => $transactions
        ];
    }
}
