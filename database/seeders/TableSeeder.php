<?php

namespace Database\Seeders;

use App\Models\Table;
use Illuminate\Database\Seeder;

class TableSeeder extends Seeder
{
    public function run()
    {
        for ($i = 1; $i <= 20; $i++) {
            Table::create([
                'table_number' => 'T-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'capacity' => rand(2, 8),
                'status' => 'available',
                'location' => 'Section ' . chr(65 + rand(0, 3)), // A, B, C, D
            ]);
        }
    }
}