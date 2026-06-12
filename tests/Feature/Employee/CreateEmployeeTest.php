<?php

namespace Tests\Feature\Employee;

use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateEmployeeTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_employee(): void
    {
        // 1. Setup
        $company = Company::create(['name' => 'Test Company']);
        $role = Role::create([
            'name' => 'Admin',
            'code' => 'admin',
            'is_active' => true,
        ]);

        $user = User::factory()->create([
            'role_id' => $role->id,
            'active_company_id' => $company->id,
        ]);

        $user->companies()->attach($company->id);

        // 2. Act
        $employeeData = [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'document_type' => 'DNI',
            'document_number' => '12345678X',
            'birth_date' => '1990-05-15',
            'gender' => 'female',
            'hire_date' => '2026-06-11',
            'status' => 'active',
            'address' => [
                [
                    'street' => 'Emp St 456',
                    'city' => 'Madrid',
                    'postal_code' => '28001',
                    'country' => 'Spain',
                    'default' => true,
                ],
            ],
            'contact' => [
                [
                    'email' => 'jane.doe@example.com',
                    'phone' => '+34600111222',
                    'default' => true,
                ],
            ],
            'bank_accounts' => [
                [
                    'name' => 'Employee Bank',
                    'account_holder' => 'Jane Doe',
                    'account_number' => 'ES99887766554433221100',
                    'swift' => 'EMPBSMMM',
                    'default' => true,
                ],
            ],
        ];

        $response = $this->actingAs($user)
            ->postJson('/api/employees', $employeeData);

        // 3. Assert
        $response->assertStatus(201);
        $response->assertJsonPath('employee.first_name', 'Jane');
        $response->assertJsonPath('employee.last_name', 'Doe');

        $this->assertDatabaseHas('employees', [
            'first_name' => 'Jane',
            'last_name' => 'Doe',
            'document_number' => '12345678X',
            'company_id' => $company->id,
        ]);

        $this->assertDatabaseHas('addresses', [
            'street' => 'Emp St 456',
            'city' => 'Madrid',
            'addressable_type' => 'App\Models\Employee',
        ]);

        $this->assertDatabaseHas('contacts', [
            'email' => 'jane.doe@example.com',
            'contactable_type' => 'App\Models\Employee',
        ]);

        $this->assertDatabaseHas('bank_accounts', [
            'account_number' => 'ES99887766554433221100',
            'bankable_type' => 'App\Models\Employee',
        ]);
    }

    public function test_fails_validation_without_required_fields(): void
    {
        // 1. Setup
        $company = Company::create(['name' => 'Test Company']);
        $role = Role::create([
            'name' => 'Admin',
            'code' => 'admin',
            'is_active' => true,
        ]);

        $user = User::factory()->create([
            'role_id' => $role->id,
            'active_company_id' => $company->id,
        ]);

        $user->companies()->attach($company->id);

        // 2. Act - Omit first_name, document_type, document_number
        $employeeData = [
            'last_name' => 'Smith',
            'hire_date' => '2026-06-11',
        ];

        $response = $this->actingAs($user)
            ->postJson('/api/employees', $employeeData);

        // 3. Assert validation errors
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['first_name', 'document_type', 'document_number']);
    }

    public function test_enforces_document_number_uniqueness_per_company(): void
    {
        // 1. Setup
        $company = Company::create(['name' => 'Test Company']);
        $role = Role::create([
            'name' => 'Admin',
            'code' => 'admin',
            'is_active' => true,
        ]);

        $user = User::factory()->create([
            'role_id' => $role->id,
            'active_company_id' => $company->id,
        ]);

        $user->companies()->attach($company->id);

        // Create an existing employee with the same document number
        \App\Models\Employee::create([
            'company_id' => $company->id,
            'first_name' => 'John',
            'last_name' => 'Doe',
            'document_type' => 'DNI',
            'document_number' => '99999999Z',
            'hire_date' => '2026-01-01',
            'status' => 'active',
        ]);

        // 2. Act - Try to create another employee with the same document number
        $employeeData = [
            'first_name' => 'Another',
            'last_name' => 'User',
            'document_type' => 'DNI',
            'document_number' => '99999999Z',
            'hire_date' => '2026-06-11',
            'status' => 'active',
        ];

        $response = $this->actingAs($user)
            ->postJson('/api/employees', $employeeData);

        // 3. Assert uniqueness failure
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['document_number']);
    }

    public function test_can_list_employees(): void
    {
        // 1. Setup
        $company = Company::create(['name' => 'Test Company']);
        $role = Role::create([
            'name' => 'Admin',
            'code' => 'admin',
            'is_active' => true,
        ]);

        $user = User::factory()->create([
            'role_id' => $role->id,
            'active_company_id' => $company->id,
        ]);

        $user->companies()->attach($company->id);

        \App\Models\Employee::create([
            'company_id' => $company->id,
            'first_name' => 'Employee 1',
            'last_name' => 'Test',
            'document_type' => 'DNI',
            'document_number' => '111',
            'hire_date' => '2026-01-01',
            'status' => 'active',
        ]);

        \App\Models\Employee::create([
            'company_id' => $company->id,
            'first_name' => 'Employee 2',
            'last_name' => 'Test',
            'document_type' => 'DNI',
            'document_number' => '222',
            'hire_date' => '2026-01-02',
            'status' => 'active',
        ]);

        // 2. Act
        $response = $this->actingAs($user)
            ->getJson('/api/employees');

        // 3. Assert
        $response->assertStatus(200);
        $response->assertJsonCount(2, 'employees');
    }
}
