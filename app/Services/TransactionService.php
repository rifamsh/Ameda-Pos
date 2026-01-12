<?php

namespace App\Services;

use App\Repositories\Interfaces\TransactionRepositoryInterface;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Exception;

class TransactionService
{
    protected $transactionRepo;
    protected $productRepo;

    public function __construct(
        TransactionRepositoryInterface $transactionRepo,
        ProductRepositoryInterface $productRepo
    ) {
        $this->transactionRepo = $transactionRepo;
        $this->productRepo = $productRepo;
    }

    public function processTransaction(array $data, $userId)
    {
        // Mulai Database Transaction
        DB::beginTransaction();

        try {
            // 1. Siapkan data header transaksi
            $transactionData = [
                'user_id' => $userId,
                'total_price' => $data['total_price'],
                'cash_amount' => $data['cash_amount'],
                'transfer_amount' => $data['transfer_amount'],
            ];

            $transaction = $this->transactionRepo->create($transactionData);

            $details = [];
            foreach ($data['items'] as $item) {
                // 2. Ambil data produk untuk cek harga & stok terbaru
                $product = $this->productRepo->findById($item['product_id']);

                if (!$product || $product->stock < $item['quantity']) {
                    throw new Exception("Stok produk {$product->name} tidak mencukupi.");
                }

                // 3. Kurangi stok produk melalui ProductRepository
                $this->productRepo->update($product->id, [
                    'stock' => $product->stock - $item['quantity']
                ]);

                // 4. Siapkan data detail
                $details[] = [
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price_at_transaction' => $product->price_retail, // Harga saat ini
                    'subtotal' => $product->price_retail * $item['quantity'],
                ];
            }

            // 5. Simpan semua detail transaksi
            $transaction->details()->createMany($details);

            DB::commit(); // Selesai dan simpan permanen
            return $transaction->load('details.product');
        } catch (Exception $e) {
            DB::rollBack(); // Batalkan semua jika ada error atau stok kurang
            throw $e;
        }
    }
}
