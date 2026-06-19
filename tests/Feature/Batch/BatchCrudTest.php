<?php

namespace Tests\Feature\Batch;

use App\Models\Batch;
use App\Models\Company;
use App\Models\InventoryStockBatch;
use App\Models\Item;
use App\Models\Role;
use App\Models\Store;
use App\Models\Unit;
use App\Models\UnitType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BatchCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Company $company;

    private Store $store;

    private Unit $unit;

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

        $this->store = Store::create([
            'company_id' => $this->company->id,
            'name' => 'Main Warehouse',
            'code' => 'WH1',
            'is_active' => true,
        ]);

        $unitType = UnitType::create([
            'company_id' => $this->company->id,
            'name' => 'Units',
            'is_active' => true,
        ]);

        $this->unit = Unit::create([
            'company_id' => $this->company->id,
            'unit_type_id' => $unitType->id,
            'code' => 'und',
            'name' => 'Units',
        ]);

        $this->actingAs($this->user);
    }

    private function createTestItem(string $sku, string $name): Item
    {
        return Item::create([
            'company_id' => $this->company->id,
            'sku' => $sku,
            'name' => $name,
            'type' => 'physical',
            'unit_id' => $this->unit->id,
            'sale_price' => 100,
            'purchase_price' => 50,
            'is_active' => true,
        ]);
    }

    public function test_can_list_batches(): void
    {
        $item = $this->createTestItem('TEST-SKU-1', 'Test Product');

        $batch = Batch::create([
            'item_id' => $item->id,
            'internal_batch_number' => 'INT-0001',
            'supplier_batch_number' => 'SUPP-XYZ',
            'status' => 'active',
            'manufactured_date' => '2026-01-01',
            'expiry_date' => '2026-12-31',
        ]);

        $response = $this->getJson('/api/batches');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'batches',
                'links',
                'meta',
            ]);

        $this->assertEquals('INT-0001', $response->json('batches.0.internal_batch_number'));
        $this->assertEquals('Test Product', $response->json('batches.0.item_name'));
        $this->assertEquals('TEST-SKU-1', $response->json('batches.0.item_sku'));
    }

    public function test_can_filter_batches_by_status(): void
    {
        $item = $this->createTestItem('TEST-SKU-1', 'Test Product');

        Batch::create([
            'item_id' => $item->id,
            'internal_batch_number' => 'INT-0001',
            'status' => 'active',
        ]);

        Batch::create([
            'item_id' => $item->id,
            'internal_batch_number' => 'INT-0002',
            'status' => 'expired',
        ]);

        $response = $this->getJson('/api/batches?status=expired');

        $response->assertStatus(200);
        $this->assertCount(1, $response->json('batches'));
        $this->assertEquals('INT-0002', $response->json('batches.0.internal_batch_number'));
    }

    public function test_can_filter_batches_by_search(): void
    {
        $item1 = $this->createTestItem('ABC-111', 'Target Product');
        $item2 = $this->createTestItem('XYZ-999', 'Other Item');

        Batch::create([
            'item_id' => $item1->id,
            'internal_batch_number' => 'BATCH-A',
            'status' => 'active',
        ]);

        Batch::create([
            'item_id' => $item2->id,
            'internal_batch_number' => 'BATCH-B',
            'status' => 'active',
        ]);

        // Search by SKU
        $response1 = $this->getJson('/api/batches?search=ABC-111');
        $response1->assertStatus(200);
        $this->assertCount(1, $response1->json('batches'));
        $this->assertEquals('BATCH-A', $response1->json('batches.0.internal_batch_number'));

        // Search by internal batch number
        $response2 = $this->getJson('/api/batches?search=BATCH-B');
        $response2->assertStatus(200);
        $this->assertCount(1, $response2->json('batches'));
        $this->assertEquals('BATCH-B', $response2->json('batches.0.internal_batch_number'));
    }

    public function test_can_filter_batches_by_store_id(): void
    {
        $item = $this->createTestItem('TEST-SKU-1', 'Test Product');
        $store2 = Store::create([
            'company_id' => $this->company->id,
            'name' => 'Store Two',
            'code' => 'WH2',
            'is_active' => true,
        ]);

        $batch1 = Batch::create([
            'item_id' => $item->id,
            'internal_batch_number' => 'BATCH-1',
            'status' => 'active',
        ]);

        $batch2 = Batch::create([
            'item_id' => $item->id,
            'internal_batch_number' => 'BATCH-2',
            'status' => 'active',
        ]);

        // batch 1 has stock on store 1
        InventoryStockBatch::create([
            'store_id' => $this->store->id,
            'batch_id' => $batch1->id,
            'quantity_on_hand' => 10.0,
            'quantity_reserved' => 0.0,
        ]);

        // batch 2 has stock on store 2
        InventoryStockBatch::create([
            'store_id' => $store2->id,
            'batch_id' => $batch2->id,
            'quantity_on_hand' => 50.0,
            'quantity_reserved' => 0.0,
        ]);

        // query for store 1
        $response = $this->getJson("/api/batches?store_id={$this->store->id}");
        $response->assertStatus(200);
        $this->assertCount(1, $response->json('batches'));
        $this->assertEquals('BATCH-1', $response->json('batches.0.internal_batch_number'));
        $this->assertEquals(10.0, $response->json('batches.0.current_stock'));
    }

    public function test_can_get_single_batch(): void
    {
        $item = $this->createTestItem('TEST-SKU-1', 'Test Product');
        $batch = Batch::create([
            'item_id' => $item->id,
            'internal_batch_number' => 'BATCH-X',
            'status' => 'active',
        ]);

        $response = $this->getJson("/api/batches/{$batch->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.internal_batch_number', 'BATCH-X');
    }

    public function test_can_update_batch_metadata(): void
    {
        $item = $this->createTestItem('TEST-SKU-1', 'Test Product');
        $batch = Batch::create([
            'item_id' => $item->id,
            'internal_batch_number' => 'BATCH-X',
            'status' => 'active',
        ]);

        $response = $this->putJson("/api/batches/{$batch->id}", [
            'supplier_batch_number' => 'SUPP-NEW-BATCH',
            'manufactured_date' => '2026-06-01',
            'expiry_date' => '2026-12-31',
            'status' => 'quarantine',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.supplier_batch_number', 'SUPP-NEW-BATCH')
            ->assertJsonPath('data.status', 'quarantine');

        $this->assertDatabaseHas('batches', [
            'id' => $batch->id,
            'supplier_batch_number' => 'SUPP-NEW-BATCH',
            'status' => 'quarantine',
            'manufactured_date' => '2026-06-01 00:00:00',
            'expiry_date' => '2026-12-31 00:00:00',
        ]);
    }

    public function test_cannot_update_invalid_batch_status(): void
    {
        $item = $this->createTestItem('TEST-SKU-1', 'Test Product');
        $batch = Batch::create([
            'item_id' => $item->id,
            'internal_batch_number' => 'BATCH-X',
            'status' => 'active',
        ]);

        $response = $this->putJson("/api/batches/{$batch->id}", [
            'status' => 'invalid_status',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['status']);
    }
}
