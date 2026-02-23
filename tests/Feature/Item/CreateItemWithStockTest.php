<?php

namespace Tests\Feature\Item;

use App\Models\Company;
use App\Models\CompanySetting;
use App\Models\InventoryStock;
use App\Models\Item;
use App\Models\Store;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateItemWithStockTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Company $company;
    private Unit $unit;
    private Store $store;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->company = Company::factory()->create();
        $this->user->companies()->attach($this->company->id);
        $this->user->active_company_id = $this->company->id;
        $this->user->save();

        // Ensure company settings exist
        CompanySetting::create([
            'company_id' => $this->company->id,
            'max_users' => 5,
            // 'currency' => 'USD', // Verify if this exists
            // 'timezone' => 'UTC' // Verify if this exists
        ]);

        $unitType = \App\Models\UnitType::create([
            'company_id' => $this->company->id,
            'name' => 'Weight',
            'is_active' => true,
        ]);

        $this->unit = Unit::create([
            'company_id' => $this->company->id,
            'unit_type_id' => $unitType->id,
            'code' => 'kg',
            'name' => 'Kilogram',
        ]);

        $this->store = Store::create([
            'company_id' => $this->company->id,
            'name' => 'Main Store',
            'is_active' => true,
        ]);
    }

    public function test_can_create_physical_item_with_initial_stock_explicit_store()
    {
        $response = $this->actingAs($this->user)->postJson('/api/items', [
            'sku' => 'TEST-SKU-001',
            'name' => 'Test Item with Stock',
            'type' => 'physical',
            'unit_id' => $this->unit->id,
            'sale_price' => 100,
            'purchase_price' => 50,
            'physical_profile' => [
                'barcode' => '123456789',
                'is_inventoriable' => true,
            ],
            // Stock data
            'store_id' => $this->store->id,
            'quantity' => 10,
        ]);

        $response->assertStatus(201);

        $itemId = $response->json('item.id');

        $this->assertDatabaseHas('inventory_stock', [
            'item_id' => $itemId,
            'store_id' => $this->store->id,
            'quantity_on_hand' => 10,
        ]);
    }

    public function test_can_create_physical_item_with_default_store_from_settings()
    {
        // Set default store in settings
        $this->company->settings()->update(['default_store_id' => $this->store->id]);

        $response = $this->actingAs($this->user)->postJson('/api/items', [
            'sku' => 'TEST-SKU-DEFAULT',
            'name' => 'Test Item Default Store',
            'type' => 'physical',
            'unit_id' => $this->unit->id,
            'physical_profile' => [
                'is_inventoriable' => true,
            ],
            // Only quantity provided, store_id omitted
            'quantity' => 25,
        ]);

        $response->assertStatus(201);

        $itemId = $response->json('item.id');

        $this->assertDatabaseHas('inventory_stock', [
            'item_id' => $itemId,
            'store_id' => $this->store->id,
            'quantity_on_hand' => 25,
        ]);
    }

    public function test_fails_to_create_stock_if_no_store_provided_and_no_default_store()
    {
        // Ensure NO default store
        $this->company->settings()->update(['default_store_id' => null]);

        $response = $this->actingAs($this->user)->postJson('/api/items', [
            'sku' => 'TEST-SKU-FAIL',
            'name' => 'Test Item Fail Stock',
            'type' => 'physical',
            'unit_id' => $this->unit->id,
            'physical_profile' => [
                'is_inventoriable' => true,
            ],
            // Only quantity provided, no store_id
            'quantity' => 5,
        ]);

        // The system creates the item but skips stock creation if no store can be determined
        $response->assertStatus(201);

        $itemId = $response->json('item.id');

        $this->assertDatabaseMissing('inventory_stock', [
            'item_id' => $itemId,
        ]);
    }
}
