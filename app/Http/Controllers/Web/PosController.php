<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\TransactionService;
use Illuminate\Http\Request;

class PosController extends Controller
{
    protected $transactionService;

    public function __construct(TransactionService $transactionService)
    {
        $this->transactionService = $transactionService;
    }

    public function index()
    {
        $categories = Category::orderBy('name')->get();
        $products = Product::with('category')->orderBy('name')->get();
        return view('pos.index', compact('categories', 'products'));
    }

    public function getProductByBarcode($barcode)
    {
        $product = Product::with('category')->where('barcode', $barcode)->first();
        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan',
            ], 404);
        }
        return response()->json([
            'success' => true,
            'data' => $product,
        ]);
    }

    public function searchProducts(Request $request)
    {
        $query = $request->get('q');
        $categoryId = $request->get('category_id');

        $products = Product::with('category')
            ->when($query, function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('barcode', 'like', "%{$query}%");
            })
            ->when($categoryId, function ($q) use ($categoryId) {
                $q->where('category_id', $categoryId);
            })
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $products,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'total_price' => 'required|numeric|min:0',
            'cash_amount' => 'required|numeric|min:0',
            'transfer_amount' => 'required|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        try {
            $transaction = $this->transactionService->processTransaction(
                $validated,
                auth()->id()
            );

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil disimpan',
                'data' => [
                    'id' => $transaction->id,
                    'total_price' => $transaction->total_price,
                    'cash_amount' => $transaction->cash_amount,
                    'transfer_amount' => $transaction->transfer_amount,
                    'change' => $transaction->cash_amount - $transaction->total_price,
                    'created_at' => $transaction->created_at->format('d/m/Y H:i'),
                    'cashier' => $transaction->user->name,
                    'items' => $transaction->details->map(function ($detail) {
                        return [
                            'product' => $detail->product->name,
                            'quantity' => $detail->quantity,
                            'price' => $detail->price_at_transaction,
                            'subtotal' => $detail->subtotal,
                        ];
                    }),
                ],
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
