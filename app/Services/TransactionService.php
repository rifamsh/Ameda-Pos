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

        DB::beginTransaction();

        try {

            $transactionData = [
                'user_id' => $userId,
                'total_price' => $data['total_price'],
                'cash_amount' => $data['cash_amount'],
                'transfer_amount' => $data['transfer_amount'],
            ];

            $transaction = $this->transactionRepo->create($transactionData);

            $details = [];
            foreach ($data['items'] as $item) {

                $product = $this->productRepo->findById($item['product_id']);

                if (!$product || $product->stock < $item['quantity']) {
                    throw new Exception("Stok produk {$product->name} tidak mencukupi.");
                }


                $this->productRepo->update($product->id, [
                    'stock' => $product->stock - $item['quantity']
                ]);


                $details[] = [
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price_at_transaction' => $product->price_retail, // Harga saat ini
                    'subtotal' => $product->price_retail * $item['quantity'],
                ];
            }


            $transaction->details()->createMany($details);

            DB::commit();
            return $transaction->load('details.product');
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
