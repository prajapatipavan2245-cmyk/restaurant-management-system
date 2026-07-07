<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            ['name' => 'Appetizers', 'slug' => 'appetizers', 'description' => 'Start your meal with our delicious appetizers'],
            ['name' => 'Main Course', 'slug' => 'main-course', 'description' => 'Hearty and fulfilling main dishes'],
            ['name' => 'Beverages', 'slug' => 'beverages', 'description' => 'Refreshing drinks and beverages'],
            ['name' => 'Desserts', 'slug' => 'desserts', 'description' => 'Sweet treats to end your meal'],
            ['name' => 'Soups', 'slug' => 'soups', 'description' => 'Warm and comforting soups'],
            ['name' => 'Salads', 'slug' => 'salads', 'description' => 'Fresh and healthy salads'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}