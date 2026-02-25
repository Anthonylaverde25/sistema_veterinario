<?php

namespace Tests\Feature\Department;

use App\Models\Company;
use App\Models\Department;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DepartmentTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Company $company;

    protected function setUp(): void
    {
        parent::setUp();

        $role = Role::create([
            'name' => 'Admin',
            'code' => 'admin',
            'is_active' => true,
        ]);

        $this->company = Company::create([
            'name' => 'Test Company',
            'email' => 'test@company.com',
            'tax_id' => '123456789',
        ]);

        $this->user = User::factory()->create([
            'role_id' => $role->id,
            'active_company_id' => $this->company->id,
        ]);

        $this->user->companies()->attach($this->company->id);

        $this->actingAs($this->user);
    }

    public function test_can_create_root_department(): void
    {
        $response = $this->postJson('/api/departments', [
            'name' => 'Human Resources',
            'code' => 'HR',
            'description' => 'HR Department',
            'manager_id' => $this->user->id,
            'is_active' => true,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('name', 'Human Resources')
            ->assertJsonPath('manager.id', $this->user->id)
            ->assertJsonPath('parent_id', null);

        $this->assertDatabaseHas('departments', [
            'name' => 'Human Resources',
            'company_id' => $this->company->id,
            'manager_id' => $this->user->id,
        ]);
    }

    public function test_can_create_subdepartment(): void
    {
        $parent = Department::create([
            'company_id' => $this->company->id,
            'name' => 'Operations',
        ]);

        $response = $this->postJson('/api/departments', [
            'name' => 'Production',
            'parent_id' => $parent->id,
            'is_active' => true,
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('name', 'Production')
            ->assertJsonPath('parent_id', $parent->id);

        $this->assertDatabaseHas('departments', [
            'name' => 'Production',
            'parent_id' => $parent->id,
        ]);
    }

    public function test_cannot_set_department_as_its_own_parent(): void
    {
        $department = Department::create([
            'company_id' => $this->company->id,
            'name' => 'Operations',
        ]);

        $response = $this->putJson("/api/departments/{$department->id}", [
            'parent_id' => $department->id,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['parent_id']);
    }

    public function test_can_list_departments_with_children(): void
    {
        $parent = Department::create([
            'company_id' => $this->company->id,
            'name' => 'Operations',
        ]);

        Department::create([
            'company_id' => $this->company->id,
            'name' => 'Production',
            'parent_id' => $parent->id,
        ]);

        $response = $this->getJson('/api/departments');

        $response->assertStatus(200);

        // Assert that the parent is in the root response array
        $response->assertJsonFragment(['name' => 'Operations']);

        // Assert that the 'children' key exists and contains the child department
        $responseData = $response->json();
        $departmentsList = $responseData['departments'] ?? $responseData['data'] ?? $responseData;

        // Find the Operations department in the response
        $operationsDept = null;
        foreach ($departmentsList as $dept) {
            if ($dept['name'] === 'Operations') {
                $operationsDept = $dept;
                break;
            }
        }

        $this->assertNotNull($operationsDept);
        $this->assertCount(1, $operationsDept['children']);
        $this->assertEquals('Production', $operationsDept['children'][0]['name']);
    }

    public function test_can_update_department(): void
    {
        $department = Department::create([
            'company_id' => $this->company->id,
            'name' => 'Old Name',
        ]);

        $response = $this->putJson("/api/departments/{$department->id}", [
            'name' => 'New Name',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('name', 'New Name');

        $this->assertDatabaseHas('departments', [
            'id' => $department->id,
            'name' => 'New Name',
        ]);
    }

    public function test_can_delete_department(): void
    {
        $department = Department::create([
            'company_id' => $this->company->id,
            'name' => 'Operations',
        ]);

        $response = $this->deleteJson("/api/departments/{$department->id}");

        $response->assertStatus(204);

        $this->assertSoftDeleted('departments', [
            'id' => $department->id,
        ]);
    }

    public function test_can_assign_users_to_department(): void
    {
        $department = Department::create([
            'company_id' => $this->company->id,
            'name' => 'IT',
        ]);

        $user1 = User::factory()->create(['active_company_id' => $this->company->id]);
        $user2 = User::factory()->create(['active_company_id' => $this->company->id]);

        $response = $this->putJson("/api/departments/{$department->id}", [
            'name' => 'IT Department',
            'user_ids' => [$user1->id, $user2->id],
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('department_user', [
            'department_id' => $department->id,
            'user_id' => $user1->id,
        ]);

        $this->assertDatabaseHas('department_user', [
            'department_id' => $department->id,
            'user_id' => $user2->id,
        ]);
    }
}
