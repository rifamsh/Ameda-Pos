<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        // 1. Mulai Database Transaction
        DB::beginTransaction();

        try {
            // 2. Simpan Header Transaksi
            $transaction = Transaction::create([
                'user_id' => auth()->id() ?? $request->user_id, // Sementara ambil dari request jika auth belum siap
                'total_price' => $request->total_price,
                'cash_amount' => $request->cash_amount ?? 0,
                'transfer_amount' => $request->transfer_amount ?? 0,
                'synced_at' => now(),
            ]);

            // 3. Loop Item Belanja
            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);

                // Cek apakah stok cukup
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stok untuk produk {$product->name} tidak mencukupi.");
                }

                // Simpan Detail Transaksi
                $transaction->details()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price_at_transaction' => $item['price'], // Harga saat transaksi
                    'subtotal' => $item['quantity'] * $item['price'],
                ]);

                // Kurangi Stok Produk
                $product->decrement('stock', $item['quantity']);

                // Catat di Stock Log
                StockLog::create([
                    'product_id' => $product->id,
                    'type' => 'out',
                    'quantity' => $item['quantity'],
                    'reason' => 'Penjualan (Trx ID: ' . $transaction->id . ')',
                ]);
            }

            // 4. Jika semua ok, Commit
            DB::commit();

            return response()->json([
                'message' => 'Transaksi berhasil disimpan',
                'data' => $transaction->load('details')
            ], 201);
        } catch (\Exception $e) {
            // 5. Jika ada error, Batalkan semua perubahan!
            DB::rollBack();
            return response()->json(['message' => 'Transaksi Gagal: ' . $e->getMessage()], 500);
        }
    }
}
