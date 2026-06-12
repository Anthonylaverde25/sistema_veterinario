<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Role;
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
        // Get roles
        $superAdminRole = Role::where('code', 'super_admin')->first();
        $adminRole = Role::where('code', 'admin')->first();
        $userRole = Role::where('code', 'user')->first();

        // Get all companies
        $companies = Company::all();
        // Fallback if no companies exist (shouldn't happen if CompanySeeder ran)
        if ($companies->isEmpty()) {
            return;
        }
        $firstCompanyId = $companies->first()->id;

        // --- Common Users (4 Total) ---
        // Attached to ALL companies

        // 1. Super Admin
        $superAdminEmployee = \App\Models\Employee::updateOrCreate(
            ['company_id' => $firstCompanyId, 'document_number' => 'SUPERADMIN-DNI'],
            [
                'first_name' => 'Super',
                'last_name' => 'Admin',
                'document_type' => 'DNI',
                'hire_date' => now(),
                'status' => 'active',
            ]
        );

        $superAdmin = User::updateOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'role_id' => $superAdminRole->id,
                'employee_id' => $superAdminEmployee->id,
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
                'active_company_id' => $firstCompanyId,
            ]
        );
        $superAdmin->companies()->sync($companies->pluck('id'));

        // 2. Admin
        $adminEmployee = \App\Models\Employee::updateOrCreate(
            ['company_id' => $firstCompanyId, 'document_number' => 'ADMIN-DNI'],
            [
                'first_name' => 'Admin',
                'last_name' => 'User',
                'document_type' => 'DNI',
                'hire_date' => now(),
                'status' => 'active',
            ]
        );

        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'role_id' => $adminRole->id,
                'employee_id' => $adminEmployee->id,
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
                'active_company_id' => $firstCompanyId,
            ]
        );
        $admin->companies()->sync($companies->pluck('id'));

        // Generator
        $faker = \Faker\Factory::create('es_ES');

        // 3 & 4. Generated Common Users
        for ($i = 0; $i < 2; $i++) {
            $firstName = $faker->firstName();
            $lastName = $faker->lastName();
            $email = $this->generateEmail($firstName, $lastName, 'common'.$i);

            $employee = \App\Models\Employee::updateOrCreate(
                ['company_id' => $firstCompanyId, 'document_number' => 'COMMON-DNI-'.$i],
                [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'document_type' => 'DNI',
                    'hire_date' => now(),
                    'status' => 'active',
                ]
            );

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'role_id' => $userRole->id,
                    'employee_id' => $employee->id,
                    'name' => $firstName,
                    'last_name' => $lastName,
                    'password' => Hash::make('123456789'),
                    'phone' => $faker->phoneNumber(),
                    'address' => $faker->address(),
                    'siglas' => $this->generateInitials($firstName, $lastName),
                    'color' => $faker->hexColor(),
                    'status' => 'active',
                    'observations' => 'Common User '.($i + 1),
                    'email_verified_at' => now(),
                    'active_company_id' => $firstCompanyId,
                ]
            );
            $user->companies()->sync($companies->pluck('id'));
        }

        // --- Specific Users (6 Total) ---
        // Attached to ONE random company

        // 5 to 10. Specific Users
        for ($i = 0; $i < 6; $i++) {
            $firstName = $faker->firstName();
            $lastName = $faker->lastName();
            $email = $this->generateEmail($firstName, $lastName, 'local'.$i);

            $company = $companies->random();

            $employee = \App\Models\Employee::updateOrCreate(
                ['company_id' => $company->id, 'document_number' => 'SPECIFIC-DNI-'.$i],
                [
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'document_type' => 'DNI',
                    'hire_date' => now(),
                    'status' => 'active',
                ]
            );

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'role_id' => $userRole->id,
                    'employee_id' => $employee->id,
                    'name' => $firstName,
                    'last_name' => $lastName,
                    'password' => Hash::make('123456789'),
                    'phone' => $faker->phoneNumber(),
                    'address' => $faker->address(),
                    'siglas' => $this->generateInitials($firstName, $lastName),
                    'color' => $faker->hexColor(),
                    'status' => 'active',
                    'observations' => 'Specific User for '.$company->name,
                    'email_verified_at' => now(),
                    'active_company_id' => $company->id,
                ]
            );
            $user->companies()->sync([$company->id]);
        }
    }

    private function generateEmail($firstName, $lastName, $suffix)
    {
        $cleanFirst = $this->cleanString($firstName);
        $cleanLast = $this->cleanString($lastName);

        return strtolower("{$cleanFirst}.{$cleanLast}.{$suffix}@example.com");
    }

    private function generateInitials($firstName, $lastName)
    {
        $cleanFirst = $this->cleanString($firstName);
        $cleanLast = $this->cleanString($lastName);

        // Take 1 from first, 2 from last
        return strtoupper(substr($cleanFirst, 0, 1).substr($cleanLast, 0, 2));
    }

    private function cleanString($string)
    {
        // Remove accents
        $check = ['á', 'é', 'í', 'ó', 'ú', 'Á', 'É', 'Í', 'Ó', 'Ú', 'ñ', 'Ñ', 'ü', 'Ü'];
        $replace = ['a', 'e', 'i', 'o', 'u', 'A', 'E', 'I', 'O', 'U', 'n', 'N', 'u', 'U'];
        $string = str_replace($check, $replace, $string);

        // Remove spaces and special chars (keep only letters/numbers)
        return preg_replace('/[^a-zA-Z0-9]/', '', $string);
    }
}
