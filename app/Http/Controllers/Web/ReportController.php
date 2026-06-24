<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function data(Request $request)
    {
        $startDate = $request->get('start_date', now()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        $transactions = Transaction::with(['user', 'details.product'])
            ->whereBetween('created_at', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59',
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        $summary = [
            'total_transactions' => $transactions->count(),
            'total_revenue' => (float) $transactions->sum('total_price'),
            'total_cash' => (float) $transactions->sum('cash_amount'),
            'total_transfer' => (float) $transactions->sum('transfer_amount'),
        ];

        $list = $transactions->map(function ($t) {
            return [
                'id' => $t->id,
                'cashier' => $t->user->name,
                'total_price' => (float) $t->total_price,
                'cash_amount' => (float) $t->cash_amount,
                'transfer_amount' => (float) $t->transfer_amount,
                'change' => (float) ($t->cash_amount - $t->total_price),
                'item_count' => $t->details->sum('quantity'),
                'created_at' => $t->created_at->format('d/m/Y H:i'),
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'period' => $startDate . ' - ' . $endDate,
                'summary' => $summary,
                'transactions' => $list,
            ],
        ]);
    }
}
