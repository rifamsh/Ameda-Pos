<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Repositories\Interfaces\TransactionRepositoryInterface;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    protected $transactionRepository;

    public function __construct(TransactionRepositoryInterface $transactionRepository)
    {
        $this->transactionRepository = $transactionRepository;
    }

    public function index()
    {
        return view('transactions.index');
    }

    public function data(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));

        $transactions = Transaction::with(['user', 'details.product'])
            ->whereBetween('created_at', [
                $startDate . ' 00:00:00',
                $endDate . ' 23:59:59',
            ])
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($t) {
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

        return response()->json(['data' => $transactions]);
    }

    public function show($id)
    {
        $transaction = $this->transactionRepository->find($id);
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $transaction->id,
                'cashier' => $transaction->user->name,
                'total_price' => (float) $transaction->total_price,
                'cash_amount' => (float) $transaction->cash_amount,
                'transfer_amount' => (float) $transaction->transfer_amount,
                'change' => (float) ($transaction->cash_amount - $transaction->total_price),
                'created_at' => $transaction->created_at->format('d/m/Y H:i'),
                'items' => $transaction->details->map(function ($d) {
                    return [
                        'product' => $d->product->name,
                        'quantity' => $d->quantity,
                        'price' => (float) $d->price_at_transaction,
                        'subtotal' => (float) $d->subtotal,
                    ];
                }),
            ],
        ]);
    }

    public function downloadReceipt($id)
    {
        $transaction = $this->transactionRepository->find($id);
        $pdf = Pdf::loadView('pdf.receipt', compact('transaction'));
        return $pdf->download('struk-' . $transaction->id . '.pdf');
    }
}
