<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Table;
use App\Models\User;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run()
    {
        // Get tables, users, and products
        $tables = Table::all();
        $users = User::whereIn('role', ['staff', 'manager', 'admin'])->get();
        $products = Product::all();

        if ($tables->isEmpty() || $users->isEmpty() || $products->isEmpty()) {
            $this->command->info('Please run TableSeeder and ProductSeeder first.');
            return;
        }

        // Create 20 sample orders
        for ($i = 1; $i <= 20; $i++) {
            $table = $tables->random();
            $user = $users->random();
            $statuses = ['pending', 'confirmed', 'preparing', 'ready', 'served', 'completed', 'cancelled'];
            $status = $statuses[array_rand($statuses)];
            
            $order = Order::create([
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'table_id' => $table->id,
                'user_id' => $user->id,
                'customer_id' => null,
                'total_amount' => 0,
                'discount_amount' => rand(0, 100),
                'tax_amount' => rand(10, 50),
                'grand_total' => 0,
                'status' => $status,
                'payment_status' => rand(0, 1) ? 'paid' : 'pending',
                'special_instructions' => rand(0, 1) ? 'No onions please' : null,
                'ordered_at' => now()->subDays(rand(0, 30)),
                'completed_at' => $status == 'completed' ? now()->subDays(rand(0, 30)) : null,
            ]);

            // Add 2-5 items to each order
            $numItems = rand(2, 5);
            $totalAmount = 0;
            $selectedProducts = $products->random($numItems);

            foreach ($selectedProducts as $product) {
                $quantity = rand(1, 3);
                $totalPrice = $product->price * $quantity;
                $totalAmount += $totalPrice;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $product->price,
                    'total_price' => $totalPrice,
                    'special_instructions' => rand(0, 1) ? 'Extra spicy' : null,
                ]);
            }

            // Update order totals
            $order->total_amount = $totalAmount;
            $order->grand_total = $totalAmount - $order->discount_amount + $order->tax_amount;
            $order->save();
        }

        $this->command->info('20 sample orders created successfully!');
    }
}