<?php

namespace Tests\Feature\Item;

use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Company $company;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::create(['name' => 'Test Company']);
        $role = Role::create(['name' => 'Admin', 'code' => 'admin', 'is_active' => true]);
        $this->user = User::factory()->create([
            'role_id' => $role->id,
            'active_company_id' => $this->company->id,
        ]);
        $this->user->companies()->attach($this->company->id);
    }

    public function test_can_create_category(): void
    {
        $data = [
            'name' => 'Electronics',
            'description' => 'Electronic devices',
            'is_active' => true,
        ];

        $response = $this->actingAs($this->user)->postJson('/api/categories', $data);

        $response->assertStatus(201)
            ->assertJsonPath('category.name', 'Electronics');

        $this->assertDatabaseHas('categories', [
            'name' => 'Electronics',
            'company_id' => $this->company->id,
        ]);
    }

    public function test_can_create_subcategory(): void
    {
        $parent = \App\Models\Category::create([
            'company_id' => $this->company->id,
            'name' => 'Computers',
            'is_active' => true,
        ]);

        $data = [
            'name' => 'Laptops',
            'parent_id' => $parent->id,
        ];

        $response = $this->actingAs($this->user)->postJson('/api/categories', $data);

        $response->assertStatus(201)
            ->assertJsonPath('category.parent_id', $parent->id);

        $this->assertDatabaseHas('categories', [
            'name' => 'Laptops',
            'parent_id' => $parent->id,
        ]);
    }

    public function test_can_list_categories_with_children(): void
    {
        $parent = \App\Models\Category::create([
            'company_id' => $this->company->id,
            'name' => 'Furniture',
            'is_active' => true,
        ]);

        $child = \App\Models\Category::create([
            'company_id' => $this->company->id,
            'name' => 'Chairs',
            'parent_id' => $parent->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->user)->getJson('/api/categories');

        $response->assertStatus(200);

        // Assert structure
        $categories = $response->json('categories');
        $foundParent = collect($categories)->firstWhere('name', 'Furniture');

        $this->assertNotNull($foundParent);
        $this->assertNotEmpty($foundParent['children']);
        $this->assertEquals('Chairs', $foundParent['children'][0]['name']);
    }

    public function test_can_update_category(): void
    {
        $category = \App\Models\Category::create([
            'company_id' => $this->company->id,
            'name' => 'Old Name',
            'is_active' => true,
        ]);

        $updateData = ['name' => 'New Name'];

        $response = $this->actingAs($this->user)->putJson("/api/categories/{$category->id}", $updateData);

        $response->assertStatus(200)
            ->assertJsonPath('category.name', 'New Name');

        $this->assertDatabaseHas('categories', ['name' => 'New Name']);
    }

    public function test_can_delete_category(): void
    {
        $category = \App\Models\Category::create([
            'company_id' => $this->company->id,
            'name' => 'To Delete',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->user)->deleteJson("/api/categories/{$category->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }
}
