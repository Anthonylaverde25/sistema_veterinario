<?php

namespace Tests\Feature\Item;

use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnitTypeTest extends TestCase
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

    public function test_can_create_unit_type(): void
    {
        $data = [
            'name' => 'Weight',
            'description' => 'Units of weight',
            'is_active' => true,
        ];

        $response = $this->actingAs($this->user)->postJson('/api/unit-types', $data);



        $response->assertStatus(201)
            ->assertJsonPath('unit_type.name', 'Weight');

        $this->assertDatabaseHas('unit_types', [
            'name' => 'Weight',
            'company_id' => $this->company->id,
        ]);
    }

    public function test_can_list_unit_types(): void
    {
        \App\Models\UnitType::create([
            'company_id' => $this->company->id,
            'name' => 'Length',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->user)->getJson('/api/unit-types');

        $response->assertStatus(200)
            ->assertJsonFragment(['name' => 'Length']);
    }

    public function test_can_update_unit_type(): void
    {
        $unitType = \App\Models\UnitType::create([
            'company_id' => $this->company->id,
            'name' => 'Volume',
            'is_active' => true,
        ]);

        $updateData = ['name' => 'Volume Updated'];

        $response = $this->actingAs($this->user)->putJson("/api/unit-types/{$unitType->id}", $updateData);

        $response->assertStatus(200)
            ->assertJsonPath('unit_type.name', 'Volume Updated');

        $this->assertDatabaseHas('unit_types', ['name' => 'Volume Updated']);
    }

    public function test_can_delete_unit_type(): void
    {
        $unitType = \App\Models\UnitType::create([
            'company_id' => $this->company->id,
            'name' => 'To Delete',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->user)->deleteJson("/api/unit-types/{$unitType->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('unit_types', ['id' => $unitType->id]);
    }
}
