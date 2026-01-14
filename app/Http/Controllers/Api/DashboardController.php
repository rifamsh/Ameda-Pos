<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Statistik Dasar (Total Hari Ini)
        $today = date('Y-m-d');
        $stats = [
            'today_revenue' => (float) Transaction::whereDate('created_at', $today)->sum('total_price'),
            'today_transactions' => Transaction::whereDate('created_at', $today)->count(),
        ];

        // 2. Grafik Penjualan 7 Hari Terakhir
        $salesChart = Transaction::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total_price) as total')
        )
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get();

        // 3. Top 5 Produk Paling Laku
        $topProducts = TransactionDetail::with('product')
            ->select('product_id', DB::raw('SUM(quantity) as total_sold'))
            ->groupBy('product_id')
            ->orderBy('total_sold', 'desc')
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->product->name,
                    'total_sold' => (int) $item->total_sold
                ];
            });

        return response()->json([
            'success' => true,
            'data' => [
                'summary' => $stats,
                'sales_chart' => $salesChart,
                'top_products' => $topProducts
            ]
        ]);
    }
}
