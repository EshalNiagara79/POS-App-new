<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Customer;
use App\Models\Product;
use Faker\Factory as Faker;

class TransactionSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $users = User::where('role', '!=', 'admin')->get();
        $customers = Customer::all();
        $products = Product::all();

        for ($i = 0; $i < 20; $i++) {
            $user = $users->random();
            $customer = $customers->random();
            $paymentMethods = ['cash', 'credit_card', 'debit_card', 'check', 'transfer'];
            $statuses = ['completed', 'cancelled', 'refunded'];

            // Random transaction number
            $transactionNumber = 'TXN-' . date('Ymd') . '-' . str_pad($i + 1, 5, '0', STR_PAD_LEFT);

            // Generate random products and calculate totals
            $subtotal = 0;
            $products_count = rand(1, 5);
            $selectedProducts = [];

            for ($j = 0; $j < $products_count; $j++) {
                $product = $products->random();
                $quantity = rand(1, 10);
                $unitPrice = $product->price;
                $lineTotal = $quantity * $unitPrice;
                $subtotal += $lineTotal;

                $selectedProducts[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'discount_per_item' => 0,
                    'line_total' => $lineTotal,
                ];
            }

            $tax = round($subtotal * 0.1, 2);
            $discount = rand(0, 5) * 10000;
            $total = $subtotal + $tax - $discount;
            $amountPaid = $total;
            $change = 0;

            if (rand(0, 1)) {
                $amountPaid = round($total + rand(10000, 100000), -3);
                $change = $amountPaid - $total;
            }

            $status = rand(0, 4) === 0 ? 'cancelled' : 'completed';

            $transaction = Transaction::create([
                'user_id' => $user->id,
                'customer_id' => $customer->id,
                'transaction_number' => $transactionNumber,
                'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                'subtotal' => $subtotal,
                'tax' => $tax,
                'discount' => $discount,
                'total' => $total,
                'amount_paid' => $amountPaid,
                'change' => $change,
                'status' => $status,
                'notes' => rand(0, 2) === 0 ? $faker->sentence() : null,
            ]);

            // Create transaction details
            foreach ($selectedProducts as $product_data) {
                \App\Models\TransactionDetail::create(array_merge(
                    ['transaction_id' => $transaction->id],
                    $product_data
                ));
            }
        }
    }
}
