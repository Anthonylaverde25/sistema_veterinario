<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class TestUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
            'phone' => '+1234567890',
            'address' => '123 Test Street',
            'siglas' => 'TSU',
            'color' => '#FF5733',
            'status' => 'active',
            'observations' => 'Test user for authentication',
            'email_verified_at' => now(),
        ]);
    }
}
