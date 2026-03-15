<?php

namespace Tests\Feature\Item;

use App\Models\Company;
use App\Models\Item;
use App\Models\Role;
use App\Models\Store;
use App\Models\Unit;
use App\Models\UnitType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryStockTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Company $company;

    private Store $store;

    private Item $item;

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

        $this->store = Store::create([
            'company_id' => $this->company->id,
            'name' => 'Main Warehouse',
            'is_active' => true,
        ]);

        $unitType = UnitType::create(['company_id' => $this->company->id, 'name' => 'W']);
        $unit = Unit::create(['company_id' => $this->company->id, 'unit_type_id' => $unitType->id, 'code' => 'kg', 'name' => 'kg']);

        $this->item = Item::create([
            'company_id' => $this->company->id,
            'sku' => 'ITEM-001',
            'name' => 'Test Item',
            'type' => 'physical',
            'unit_id' => $unit->id,
        ]);
    }

    public function test_can_create_inventory_stock(): void
    {
        $data = [
            'store_id' => $this->store->id,
            'item_id' => $this->item->id,
            'quantity_on_hand' => 100.5,
            'quantity_reserved' => 5.0,
        ];

        $response = $this->actingAs($this->user)->postJson('/api/inventory-stocks', $data);

        $response->assertStatus(201)
            ->assertJsonPath('inventory_stock.quantity_on_hand', 100.5)
            ->assertJsonPath('inventory_stock.available_quantity', 95.5);

        $this->assertDatabaseHas('inventory_stock', [
            'store_id' => $this->store->id,
            'item_id' => $this->item->id,
            'quantity_on_hand' => 100.5,
        ]);
    }

    public function test_can_update_inventory_stock(): void
    {
        $stock = \App\Models\InventoryStock::create([
            'store_id' => $this->store->id,
            'item_id' => $this->item->id,
            'quantity_on_hand' => 50,
            'quantity_reserved' => 0,
        ]);

        $updateData = [
            'quantity_on_hand' => 60,
            'quantity_reserved' => 10,
        ];

        $response = $this->actingAs($this->user)->putJson("/api/inventory-stocks/{$stock->id}", $updateData);

        $response->assertStatus(200)
            ->assertJsonPath('inventory_stock.quantity_on_hand', 60)
            ->assertJsonPath('inventory_stock.available_quantity', 50);

        $this->assertDatabaseHas('inventory_stock', [
            'id' => $stock->id,
            'quantity_on_hand' => 60,
        ]);
    }

    public function test_can_delete_inventory_stock(): void
    {
        $stock = \App\Models\InventoryStock::create([
            'store_id' => $this->store->id,
            'item_id' => $this->item->id,
            'quantity_on_hand' => 10,
        ]);

        $response = $this->actingAs($this->user)->deleteJson("/api/inventory-stocks/{$stock->id}");

        $response->assertStatus(200);
        $this->assertDatabaseMissing('inventory_stock', ['id' => $stock->id]);
    }
}
