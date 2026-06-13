<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Farm Admin',
            'email' => 'admin@poultryfarm.com',
            'phone' => '+234 123 456 7890',
            'address' => '123 Farm Road, Countryside',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'John Customer',
            'email' => 'customer@example.com',
            'phone' => '+234 987 654 3210',
            'address' => '456 Customer Street, City',
            'password' => Hash::make('password123'),
            'role' => 'customer',
        ]);
    }
}