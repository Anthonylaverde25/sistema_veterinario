<?php

namespace Tests\Feature\Users;

use App\Models\Company;
use App\Models\Department;
use App\Models\JobPosition;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateUserWithEmployeeTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_user_with_employee_attached(): void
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

        $creator = User::factory()->create([
            'role_id' => $role->id,
            'active_company_id' => $company->id,
        ]);
        $creator->companies()->attach($company->id);

        $department = Department::create([
            'company_id' => $company->id,
            'name' => 'IT Department',
            'code' => 'IT',
            'description' => 'Information Technology',
            'is_active' => true,
        ]);

        $jobPosition = JobPosition::create([
            'company_id' => $company->id,
            'department_id' => $department->id,
            'name' => 'Software Engineer',
            'code' => 'SWE',
            'is_active' => true,
        ]);

        $userData = [
            'name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john.doe@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role_id' => $role->id,
            'phone' => '+123456789',
            'department_id' => $department->id,
            'job_position_id' => $jobPosition->id,
            'document_type' => 'DNI',
            'document_number' => '12345678X',
        ];

        // 2. Act
        $response = $this->actingAs($creator)
            ->postJson('/api/users', $userData);

        // 3. Assert
        $response->assertStatus(201);
        $response->assertJsonPath('user.name', 'John');

        $userId = $response->json('user.id');

        $this->assertDatabaseHas('users', [
            'id' => $userId,
            'email' => 'john.doe@example.com',
        ]);

        $user = User::find($userId);
        $this->assertNotNull($user->employee_id);

        $this->assertDatabaseHas('employees', [
            'id' => $user->employee_id,
            'company_id' => $company->id,
            'department_id' => $department->id,
            'job_position_id' => $jobPosition->id,
            'document_number' => '12345678X',
        ]);

        $this->assertDatabaseHas('employee_user', [
            'user_id' => $user->id,
            'employee_id' => $user->employee_id,
        ]);
    }
}
