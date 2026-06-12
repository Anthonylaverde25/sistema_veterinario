<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $company = \App\Models\Company::first() ?? \App\Models\Company::create(['name' => 'Test Company']);

        $employee = \App\Models\Employee::create([
            'company_id' => $company->id,
            'first_name' => 'Test',
            'last_name' => 'User',
            'document_type' => 'DNI',
            'document_number' => 'TESTUSER-DNI',
            'hire_date' => now(),
            'status' => 'active',
        ]);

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
            'employee_id' => $employee->id,
        ]);
    }
}
