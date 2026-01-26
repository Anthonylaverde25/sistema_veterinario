<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get roles
        $superAdminRole = Role::where('code', 'super_admin')->first();
        $adminRole = Role::where('code', 'admin')->first();
        $userRole = Role::where('code', 'user')->first();

        // Get all companies created by CompanySeeder
        $companies = Company::all();
        $firstCompany = $companies->first();

        // Create superadmin user
        $superAdmin = User::updateOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'role_id' => $superAdminRole->id,
                'name' => 'Super',
                'last_name' => 'Admin',
                'password' => Hash::make('123456789'),
                'phone' => '+1234567890',
                'address' => '123 Admin Street',
                'siglas' => 'SAD',
                'color' => '#FF0000',
                'status' => 'active',
                'observations' => 'Super Administrator',
                'email_verified_at' => now(),
                'active_company_id' => $firstCompany ? $firstCompany->id : null,
            ]
        );
        $superAdmin->companies()->sync($companies->pluck('id'));

        // Create admin user
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'role_id' => $adminRole->id,
                'name' => 'Admin',
                'last_name' => 'User',
                'password' => Hash::make('123456789'),
                'phone' => '+1234567891',
                'address' => '124 Admin Street',
                'siglas' => 'ADM',
                'color' => '#00FF00',
                'status' => 'active',
                'observations' => 'Administrator',
                'email_verified_at' => now(),
                'active_company_id' => $firstCompany ? $firstCompany->id : null,
            ]
        );
        $admin->companies()->sync($companies->pluck('id'));

        // Create regular user
        $user = User::updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'role_id' => $userRole->id,
                'name' => 'Regular',
                'last_name' => 'User',
                'password' => Hash::make('123456789'),
                'phone' => '+1234567892',
                'address' => '125 User Street',
                'siglas' => 'USR',
                'color' => '#0000FF',
                'status' => 'active',
                'observations' => 'Regular User',
                'email_verified_at' => now(),
                'active_company_id' => $firstCompany ? $firstCompany->id : null,
            ]
        );
        $user->companies()->sync($companies->pluck('id'));
    }
}
