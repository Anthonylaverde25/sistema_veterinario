<?php

namespace Tests\Feature\Item;

use App\Models\Company;
use App\Models\Role;
use App\Models\UnitType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UnitTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Company $company;

    private UnitType $unitType;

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

        $this->unitType = UnitType::create([
            'company_id' => $this->company->id,
            'name' => 'Weight',
            'is_active' => true,
        ]);
    }

    public function test_can_create_unit(): void
    {
        $data = [
            'unit_type_id' => $this->unitType->id,
            'code' => 'kg',
            'name' => 'Kilogram',
        ];

        $response = $this->actingAs($this->user)->postJson('/api/units', $data);

        $response->assertStatus(201)
            ->assertJsonPath('unit.code', 'kg');

        $this->assertDatabaseHas('units', [
            'code' => 'kg',
            'company_id' => $this->company->id,
        ]);
    }

    public function test_can_list_units(): void
    {
        \App\Models\Unit::create([
            'company_id' => $this->company->id,
            'unit_type_id' => $this->unitType->id,
            'code' => 'm',
            'name' => 'Meter',
        ]);

        $response = $this->actingAs($this->user)->getJson('/api/units');

        $response->assertStatus(200)
            ->assertJsonFragment(['code' => 'm']);
    }

    public function test_can_update_unit(): void
    {
        $unit = \App\Models\Unit::create([
            'company_id' => $this->company->id,
            'unit_type_id' => $this->unitType->id,
            'code' => 'l',
            'name' => 'Liter',
        ]);

        $updateData = ['name' => 'Liters'];

        $response = $this->actingAs($this->user)->putJson("/api/units/{$unit->id}", $updateData);

        $response->assertStatus(200)
            ->assertJsonPath('unit.name', 'Liters');

        $this->assertDatabaseHas('units', ['name' => 'Liters']);
    }

    public function test_can_delete_unit(): void
    {
        $unit = \App\Models\Unit::create([
            'company_id' => $this->company->id,
            'unit_type_id' => $this->unitType->id,
            'code' => 'del',
            'name' => 'To Delete',
        ]);

        $response = $this->actingAs($this->user)->deleteJson("/api/units/{$unit->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('units', ['id' => $unit->id]);
    }
}
