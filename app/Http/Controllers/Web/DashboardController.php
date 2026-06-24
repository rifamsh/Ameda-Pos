<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = date('Y-m-d');

        $todayRevenue = (float) Transaction::whereDate('created_at', $today)->sum('total_price');
        $todayTransactions = Transaction::whereDate('created_at', $today)->count();

        $salesChart = Transaction::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total_price) as total')
        )
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->orderBy('date', 'ASC')
            ->get()
            ->keyBy('date');

        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dayName = now()->subDays($i)->isoFormat('dddd');
            $chartData[] = [
                'date' => $dayName,
                'total' => (float) ($salesChart[$date]->total ?? 0),
                'is_today' => $i === 0,
            ];
        }

        $topProducts = TransactionDetail::with('product')
            ->select('product_id', DB::raw('SUM(quantity) as total_sold'))
            ->groupBy('product_id')
            ->orderBy('total_sold', 'desc')
            ->take(5)
            ->get()
            ->map(function ($item) {
                return [
                    'name' => $item->product->name,
                    'total_sold' => (int) $item->total_sold,
                ];
            });

        return view('dashboard.index', compact(
            'todayRevenue',
            'todayTransactions',
            'chartData',
            'topProducts'
        ));
    }
}
