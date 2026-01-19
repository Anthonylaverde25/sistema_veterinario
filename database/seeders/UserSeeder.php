<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create superadmin user
        User::create([
            'name' => 'Super',
            'last_name' => 'Admin',
            'email' => 'superadmin@example.com',
            'password' => Hash::make('123456789'),
            'phone' => '+1234567890',
            'address' => '123 Admin Street',
            'siglas' => 'SAD',
            'color' => '#FF0000',
            'status' => 'active',
            'observations' => 'Super Administrator',
            'email_verified_at' => now(),
        ]);

        // Create admin user
        User::create([
            'name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@example.com',
            'password' => Hash::make('123456789'),
            'phone' => '+1234567891',
            'address' => '124 Admin Street',
            'siglas' => 'ADM',
            'color' => '#00FF00',
            'status' => 'active',
            'observations' => 'Administrator',
            'email_verified_at' => now(),
        ]);

        // Create regular user
        User::create([
            'name' => 'Regular',
            'last_name' => 'User',
            'email' => 'user@example.com',
            'password' => Hash::make('123456789'),
            'phone' => '+1234567892',
            'address' => '125 User Street',
            'siglas' => 'USR',
            'color' => '#0000FF',
            'status' => 'active',
            'observations' => 'Regular User',
            'email_verified_at' => now(),
        ]);
    }
}
