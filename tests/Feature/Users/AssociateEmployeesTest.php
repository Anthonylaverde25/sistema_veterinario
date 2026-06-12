<?php

namespace Tests\Feature\Users;

use App\Models\Company;
use App\Models\Employee;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssociateEmployeesTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_associate_employees_to_user(): void
    {
        // 1. Setup
        $company = Company::create([
            'name' => 'Test Company',
            'cif' => '12345678A',
        ]);
        $role = Role::create([
            'name' => 'Admin',
            'code' => 'admin',
            'description' => 'Admin role',
            'is_active' => true,
        ]);

        $user = User::factory()->create([
            'role_id' => $role->id,
            'active_company_id' => $company->id,
        ]);
        $user->companies()->attach($company->id);

        $employee1 = Employee::create([
            'company_id' => $company->id,
            'first_name' => 'Employee 1',
            'last_name' => 'Test',
            'document_type' => 'DNI',
            'document_number' => '11111111A',
            'hire_date' => '2026-01-01',
            'status' => 'active',
        ]);

        $employee2 = Employee::create([
            'company_id' => $company->id,
            'first_name' => 'Employee 2',
            'last_name' => 'Test',
            'document_type' => 'DNI',
            'document_number' => '22222222B',
            'hire_date' => '2026-01-02',
            'status' => 'active',
        ]);

        // 2. Act
        $response = $this->actingAs($user)
            ->postJson("/api/users/{$user->id}/associate-employees", [
                'employee_ids' => [$employee1->id, $employee2->id],
            ]);

        // 3. Assert
        $response->assertStatus(200);
        $response->assertJsonPath('user.id', $user->id);
        $response->assertJsonCount(2, 'user.authorized_employees');

        $this->assertDatabaseHas('employee_user', [
            'user_id' => $user->id,
            'employee_id' => $employee1->id,
        ]);

        $this->assertDatabaseHas('employee_user', [
            'user_id' => $user->id,
            'employee_id' => $employee2->id,
        ]);
    }

    public function test_fails_association_with_invalid_employee_ids(): void
    {
        // 1. Setup
        $company = Company::create([
            'name' => 'Test Company',
            'cif' => '12345678A',
        ]);
        $role = Role::create([
            'name' => 'Admin',
            'code' => 'admin',
            'description' => 'Admin role',
            'is_active' => true,
        ]);

        $user = User::factory()->create([
            'role_id' => $role->id,
            'active_company_id' => $company->id,
        ]);
        $user->companies()->attach($company->id);

        // 2. Act - Usar ID inexistente (9999)
        $response = $this->actingAs($user)
            ->postJson("/api/users/{$user->id}/associate-employees", [
                'employee_ids' => [9999],
            ]);

        // 3. Assert
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['employee_ids.0']);
    }
}
