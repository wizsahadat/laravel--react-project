<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin account — password reset to a bcrypt hash so Laravel Auth can verify it.
        // পুরনো (React+PHP) admin পাসওয়ার্ড MD5 ছিল, তাই এখানে নতুন করে সেট করা হলো।
        User::updateOrCreate(
            ['email' => 'wizsahadat@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('admin123'),
                'phone' => '01827505973',
                'role' => 'admin',
            ]
        );

        // Demo customer account
        User::updateOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Demo Customer',
                'password' => Hash::make('password123'),
                'phone' => '01700000000',
                'role' => 'user',
            ]
        );
    }
}
