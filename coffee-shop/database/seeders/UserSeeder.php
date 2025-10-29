<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin Coffee Shop',
            'email' => 'admin@coffeeshop.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Jl. Coffee Street No. 123',
        ]);

        // Regular users
        $users = [
            ['name' => 'John Doe', 'email' => 'john@example.com', 'phone' => '081234567891'],
            ['name' => 'Jane Smith', 'email' => 'jane@example.com', 'phone' => '081234567892'],
            ['name' => 'Bob Wilson', 'email' => 'bob@example.com', 'phone' => '081234567893'],
            ['name' => 'Alice Brown', 'email' => 'alice@example.com', 'phone' => '081234567894'],
            ['name' => 'Charlie Davis', 'email' => 'charlie@example.com', 'phone' => '081234567895'],
            ['name' => 'Diana Evans', 'email' => 'diana@example.com', 'phone' => '081234567896'],
            ['name' => 'Frank Miller', 'email' => 'frank@example.com', 'phone' => '081234567897'],
            ['name' => 'Grace Taylor', 'email' => 'grace@example.com', 'phone' => '081234567898'],
            ['name' => 'Henry Anderson', 'email' => 'henry@example.com', 'phone' => '081234567899'],
            ['name' => 'Ivy Thomas', 'email' => 'ivy@example.com', 'phone' => '081234567800'],
        ];

        foreach ($users as $user) {
            User::create([
                'name' => $user['name'],
                'email' => $user['email'],
                'google_id' => 'google_' . rand(100000, 999999),
                'avatar' => 'https://ui-avatars.com/api/?name=' . urlencode($user['name']),
                'phone' => $user['phone'],
                'address' => 'Jl. Example Street No. ' . rand(1, 100),
                'role' => 'user',
            ]);
        }
    }
}
