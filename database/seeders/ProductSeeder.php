<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $categories = Category::all();
        
        if ($categories->isEmpty()) {
            $this->command->info('Please run CategorySeeder first.');
            return;
        }

        $products = [
            [
                'name' => 'Margherita Pizza',
                'price' => 299,
                'description' => 'Classic pizza with tomato sauce and mozzarella',
                'stock_quantity' => 50,
                'is_available' => true,
            ],
            [
                'name' => 'Chicken Burger',
                'price' => 199,
                'description' => 'Grilled chicken burger with lettuce and mayo',
                'stock_quantity' => 30,
                'is_available' => true,
            ],
            [
                'name' => 'Paneer Tikka',
                'price' => 249,
                'description' => 'Spicy paneer tikka with mint chutney',
                'stock_quantity' => 25,
                'is_available' => true,
            ],
            [
                'name' => 'French Fries',
                'price' => 99,
                'description' => 'Crispy golden fries with seasoning',
                'stock_quantity' => 100,
                'is_available' => true,
            ],
            [
                'name' => 'Cold Coffee',
                'price' => 149,
                'description' => 'Chilled coffee with ice cream',
                'stock_quantity' => 40,
                'is_available' => true,
            ],
            [
                'name' => 'Chocolate Brownie',
                'price' => 179,
                'description' => 'Warm brownie with chocolate sauce',
                'stock_quantity' => 20,
                'is_available' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create([
                'name' => $product['name'],
                'slug' => Str::slug($product['name']),
                'category_id' => $categories->random()->id,
                'price' => $product['price'],
                'description' => $product['description'],
                'stock_quantity' => $product['stock_quantity'],
                'is_available' => $product['is_available'],
            ]);
        }

        $this->command->info('Products created successfully!');
    }
}