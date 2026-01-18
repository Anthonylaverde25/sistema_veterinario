<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@example.com',
            'status' => 'active',
        ]);

        // Create 50 random users
        User::factory()->count(50)->create();

        // Create 10 active users
        User::factory()->count(10)->active()->create();

        // Create 5 users that need password change
        User::factory()->count(5)->needsPasswordChange()->create();
    }
}
