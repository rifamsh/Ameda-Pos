<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $kasir = User::where('role', 'kasir')->first();
        $products = Product::all();

        if (!$kasir || $products->isEmpty()) {
            return;
        }

        for ($daysAgo = 6; $daysAgo >= 0; $daysAgo--) {
            $date = now()->subDays($daysAgo);
            $transactionCount = rand(1, 4);

            for ($t = 0; $t < $transactionCount; $t++) {
                $itemCount = rand(1, 5);
                $items = [];
                $totalPrice = 0;

                $usedProducts = [];

                for ($i = 0; $i < $itemCount; $i++) {
                    $product = $products->random(1)->first();
                    $key = $product->id;

                    if (isset($usedProducts[$key])) {
                        $usedProducts[$key]['qty']++;
                    } else {
                        $usedProducts[$key] = ['product' => $product, 'qty' => 1];
                    }
                }

                foreach ($usedProducts as $item) {
                    $product = $item['product'];
                    $qty = $item['qty'];
                    $subtotal = $product->price_retail * $qty;
                    $totalPrice += $subtotal;
                    $items[] = [
                        'product_id' => $product->id,
                        'quantity' => $qty,
                        'price_at_transaction' => $product->price_retail,
                        'subtotal' => $subtotal,
                    ];
                }

                $cashAmount = $totalPrice;
                $transferAmount = 0;

                $paymentType = rand(1, 3);
                if ($paymentType === 1) {
                    $cashAmount = 0;
                    $transferAmount = $totalPrice;
                } elseif ($paymentType === 2) {
                    $cashAmount = (int) round($totalPrice * 0.6);
                    $transferAmount = $totalPrice - $cashAmount;
                }

                $transaction = Transaction::create([
                    'user_id' => $kasir->id,
                    'total_price' => $totalPrice,
                    'cash_amount' => $cashAmount,
                    'transfer_amount' => $transferAmount,
                    'created_at' => $date->copy()->addHours(rand(8, 20))->addMinutes(rand(0, 59)),
                    'updated_at' => $date->copy()->addHours(rand(8, 20))->addMinutes(rand(0, 59)),
                ]);

                foreach ($items as $detail) {
                    $transaction->details()->create($detail);
                }
            }
        }
    }
}
