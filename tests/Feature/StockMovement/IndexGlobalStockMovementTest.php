<?php

namespace Tests\Feature\StockMovement;

use App\Models\Batch;
use App\Models\Company;
use App\Models\Item;
use App\Models\Partner;
use App\Models\StockMovement;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class IndexGlobalStockMovementTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Company $company;

    private Store $store;

    private Item $item;

    private Item $otherItem;

    private Partner $partner;

    private \App\Models\Unit $unit;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\App\Http\Middleware\IdentifyTenant::class);

        $this->company = Company::factory()->create();
        $role = \App\Models\Role::create(['name' => 'Owner', 'code' => 'owner', 'is_active' => true]);
        $this->user = User::factory()->create(['role_id' => $role->id, 'active_company_id' => $this->company->id]);
        $this->user->companies()->attach($this->company->id);

        $this->store = Store::create([
            'company_id' => $this->company->id,
            'name' => 'Main Store',
            'is_default' => true,
            'is_active' => true,
        ]);

        $unitType = \App\Models\UnitType::create(['company_id' => $this->company->id, 'name' => 'Weight', 'is_active' => true]);
        $this->unit = \App\Models\Unit::create(['company_id' => $this->company->id, 'unit_type_id' => $unitType->id, 'code' => 'kg', 'name' => 'Kilogram']);

        $this->item = Item::create([
            'company_id' => $this->company->id,
            'unit_id' => $this->unit->id,
            'name' => 'Test Item 1',
            'sku' => 'TEST-01',
            'type' => 'physical',
        ]);

        $this->otherItem = Item::create([
            'company_id' => $this->company->id,
            'unit_id' => $this->unit->id,
            'name' => 'Test Item 2',
            'sku' => 'TEST-02',
            'type' => 'physical',
        ]);

        $this->partner = Partner::create([
            'company_id' => $this->company->id,
            'name' => 'Test Supplier',
            'is_active' => true,
        ]);

        Sanctum::actingAs($this->user);
    }

    public function test_can_list_all_stock_movements_globally()
    {
        // 5 movements for item 1
        for ($i = 0; $i < 5; $i++) {
            StockMovement::create([
                'item_id' => $this->item->id,
                'destination_store_id' => $this->store->id,
                'user_id' => $this->user->id,
                'type' => 'entry',
                'reason' => 'adjustment',
                'quantity' => 10,
            ]);
        }

        // 3 movements for item 2
        for ($i = 0; $i < 3; $i++) {
            StockMovement::create([
                'item_id' => $this->otherItem->id,
                'destination_store_id' => $this->store->id,
                'user_id' => $this->user->id,
                'type' => 'entry',
                'reason' => 'purchase',
                'quantity' => 5,
            ]);
        }

        $response = $this->getJson('/api/stock-movements');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id',
                        'item_id',
                        'quantity',
                        'type',
                        'reason',
                        'created_at',
                        'user',
                        'item' => [
                            'id',
                            'name',
                            'sku',
                        ],
                    ],
                ],
                'meta',
            ]);

        $this->assertEquals(8, $response->json('meta.total'));
    }

    public function test_can_filter_stock_movements_by_item()
    {
        StockMovement::create([
            'item_id' => $this->item->id,
            'destination_store_id' => $this->store->id,
            'user_id' => $this->user->id,
            'type' => 'entry',
            'reason' => 'adjustment',
            'quantity' => 10,
        ]);

        StockMovement::create([
            'item_id' => $this->otherItem->id,
            'destination_store_id' => $this->store->id,
            'user_id' => $this->user->id,
            'type' => 'entry',
            'reason' => 'purchase',
            'quantity' => 5,
        ]);

        $response = $this->getJson("/api/stock-movements?item_id={$this->item->id}");
        $response->assertStatus(200);
        $this->assertEquals(1, $response->json('meta.total'));
        $this->assertEquals($this->item->id, $response->json('data.0.item_id'));
    }

    public function test_can_filter_stock_movements_by_partner()
    {
        $batch = Batch::create([
            'item_id' => $this->item->id,
            'internal_batch_number' => 'BATCH-001',
            'partner_id' => $this->partner->id,
            'status' => 'active',
        ]);

        // Movimiento con lote asociado a partner
        StockMovement::create([
            'item_id' => $this->item->id,
            'batch_id' => $batch->id,
            'destination_store_id' => $this->store->id,
            'user_id' => $this->user->id,
            'type' => 'entry',
            'reason' => 'purchase',
            'quantity' => 10,
        ]);

        // Movimiento sin lote (sin partner)
        StockMovement::create([
            'item_id' => $this->otherItem->id,
            'destination_store_id' => $this->store->id,
            'user_id' => $this->user->id,
            'type' => 'entry',
            'reason' => 'adjustment',
            'quantity' => 5,
        ]);

        $response = $this->getJson("/api/stock-movements?partner_id={$this->partner->id}");
        $response->assertStatus(200);
        $this->assertEquals(1, $response->json('meta.total'));
    }
}
