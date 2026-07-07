<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            TableSeeder::class,
            ProductSeeder::class,
            OrderSeeder::class, 
            NotificationSeeder::class,
        ]);
    }
}