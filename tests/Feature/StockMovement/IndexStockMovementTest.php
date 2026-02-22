<?php

namespace Tests\Feature\StockMovement;

use App\Domain\Enums\Role;
use App\Models\Company;
use App\Models\Item;
use App\Models\StockMovement;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class IndexStockMovementTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Company $company;
    private Store $store;
    private Item $item;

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

        // Creamos un item
        $this->item = Item::create([
            'company_id' => $this->company->id,
            'unit_id' => $this->unit->id,
            'name' => 'Test Item 1',
            'sku' => 'TEST-01',
            'type' => 'physical',
        ]);

        Sanctum::actingAs($this->user);
    }

    public function test_can_list_stock_movements_for_item()
    {
        // Creamos 20 movimientos para este item
        for ($i = 0; $i < 20; $i++) {
            StockMovement::create([
                'item_id' => $this->item->id,
                'destination_store_id' => $this->store->id,
                'user_id' => $this->user->id,
                'type' => 'entry',
                'reason' => 'adjustment',
                'quantity' => 10,
            ]);
        }

        // Creamos movimientos para OTRO item para asegurar que no se filtren
        $otherItem = Item::create([
            'company_id' => $this->company->id,
            'unit_id' => $this->unit->id,
            'name' => 'Test Item 2',
            'sku' => 'TEST-02',
            'type' => 'physical'
        ]);
        for ($i = 0; $i < 5; $i++) {
            StockMovement::create([
                'item_id' => $otherItem->id,
                'destination_store_id' => $this->store->id,
                'user_id' => $this->user->id,
                'type' => 'entry',
                'reason' => 'purchase',
                'quantity' => 5,
            ]);
        }

        $response = $this->getJson("/api/items/{$this->item->id}/stock-movements?per_page=15");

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
                        'destination_store',
                    ]
                ],
                'meta' => [
                    'current_page',
                    'last_page',
                    'per_page',
                    'total',
                ]
            ]);

        // Verificar paginación
        $this->assertEquals(15, count($response->json('data')));
        $this->assertEquals(20, $response->json('meta.total'));
        $this->assertEquals(1, $response->json('meta.current_page'));
    }
}
