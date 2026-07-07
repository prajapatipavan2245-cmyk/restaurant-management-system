<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@restaurant.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'phone' => '9876543210',
        ]);

        // Manager User
        User::create([
            'name' => 'Manager',
            'email' => 'manager@restaurant.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
            'phone' => '9876543211',
        ]);

        // Staff Users
        User::create([
            'name' => 'Staff 1',
            'email' => 'staff1@restaurant.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'phone' => '9876543212',
        ]);

        User::create([
            'name' => 'Staff 2',
            'email' => 'staff2@restaurant.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'phone' => '9876543213',
        ]);
    }
}