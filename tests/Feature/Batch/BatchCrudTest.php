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

    public function test_can_get_incomplete_batches_from_dashboard(): void
    {
        $item = $this->createTestItem('TEST-SKU-1', 'Test Product');

        // Incomplete batch (no supplier batch number)
        $batch1 = Batch::create([
            'item_id' => $item->id,
            'internal_batch_number' => 'INT-INC-01',
            'supplier_batch_number' => null,
            'status' => 'active',
        ]);

        // Complete batch (has supplier batch number)
        $batch2 = Batch::create([
            'item_id' => $item->id,
            'internal_batch_number' => 'INT-COM-01',
            'supplier_batch_number' => 'SUPP-12345',
            'status' => 'active',
        ]);

        $response = $this->getJson('/api/dashboard/incomplete-batches');

        $response->assertStatus(200)
            ->assertJsonPath('count', 1)
            ->assertJsonPath('batches.0.id', $batch1->id)
            ->assertJsonPath('batches.0.internal_batch_number', 'INT-INC-01')
            ->assertJsonPath('batches.0.item.sku', 'TEST-SKU-1');
    }

    public function test_dashboard_incomplete_batches_filters_by_active_company(): void
    {
        // Active company item and batch
        $itemActive = $this->createTestItem('ACT-SKU', 'Active Co Product');
        $batchActive = Batch::create([
            'item_id' => $itemActive->id,
            'internal_batch_number' => 'INT-ACT-01',
            'supplier_batch_number' => null,
            'status' => 'active',
        ]);

        // Another company, item and batch
        $otherCompany = Company::create([
            'name' => 'Other Company',
            'email' => 'other@company.com',
            'tax_id' => '987654321',
        ]);

        $itemOther = Item::create([
            'company_id' => $otherCompany->id,
            'sku' => 'OTH-SKU',
            'name' => 'Other Co Product',
            'type' => 'physical',
            'unit_id' => $this->unit->id,
            'sale_price' => 100,
            'purchase_price' => 50,
            'is_active' => true,
        ]);

        $batchOther = Batch::create([
            'item_id' => $itemOther->id,
            'internal_batch_number' => 'INT-OTH-01',
            'supplier_batch_number' => null,
            'status' => 'active',
        ]);

        $response = $this->getJson('/api/dashboard/incomplete-batches');

        $response->assertStatus(200)
            ->assertJsonPath('count', 1)
            ->assertJsonPath('batches.0.id', $batchActive->id)
            ->assertJsonMissing(['id' => $batchOther->id]);
    }

    public function test_can_get_dashboard_kpis(): void
    {
        $currency = \App\Models\Currency::create([
            'code' => 'EUR',
            'name' => 'Euro',
            'symbol' => '€',
            'precision' => 2,
            'active' => true,
        ]);

        $docType = \App\Models\DocumentType::create([
            'name' => 'Invoice',
            'code' => 'INV',
            'module' => 'SALES',
            'is_active' => true,
        ]);

        $status = \App\Models\DocumentStatus::create([
            'name' => 'Issued',
            'key' => 'issued',
        ]);

        // Create sale document
        \App\Models\Document::create([
            'company_id' => $this->company->id,
            'document_type_id' => $docType->id,
            'operation' => 'sale',
            'document_status_id' => $status->id,
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(30)->toDateString(),
            'total' => 1500.0,
            'subtotal' => 1500.0,
            'tax_total' => 0.0,
            'year' => now()->year,
            'number' => 1,
            'series' => 'A',
            'number_serie' => 'A-000001',
            'currency_id' => $currency->id,
            'created_by' => $this->user->id,
        ]);

        // Create purchase document
        \App\Models\Document::create([
            'company_id' => $this->company->id,
            'document_type_id' => $docType->id,
            'operation' => 'purchase',
            'document_status_id' => $status->id,
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(30)->toDateString(),
            'total' => 800.0,
            'subtotal' => 800.0,
            'tax_total' => 0.0,
            'year' => now()->year,
            'number' => 2,
            'series' => 'B',
            'number_serie' => 'B-000002',
            'currency_id' => $currency->id,
            'created_by' => $this->user->id,
        ]);

        $response = $this->getJson('/api/dashboard/kpis');

        $response->assertStatus(200)
            ->assertJsonPath('sales.total', 1500)
            ->assertJsonPath('sales.percent', 15) // 1500 / 10000 * 100 = 15%
            ->assertJsonPath('expenses.total', 800)
            ->assertJsonPath('expenses.percent', 16); // 800 / 5000 * 100 = 16%
    }

    public function test_can_get_dashboard_sales_purchases_summary(): void
    {
        $currency = \App\Models\Currency::create([
            'code' => 'EUR',
            'name' => 'Euro',
            'symbol' => '€',
            'precision' => 2,
            'active' => true,
        ]);

        $docType = \App\Models\DocumentType::create([
            'name' => 'Invoice',
            'code' => 'INV',
            'module' => 'SALES',
            'is_active' => true,
        ]);

        $status = \App\Models\DocumentStatus::create([
            'name' => 'Issued',
            'key' => 'issued',
        ]);

        // Create documents
        $docSale = \App\Models\Document::create([
            'company_id' => $this->company->id,
            'document_type_id' => $docType->id,
            'operation' => 'sale',
            'document_status_id' => $status->id,
            'issue_date' => now()->toDateString(),
            'total' => 2000.0,
            'subtotal' => 2000.0,
            'tax_total' => 0.0,
            'year' => now()->year,
            'number' => 1,
            'series' => 'A',
            'number_serie' => 'A-000001',
            'currency_id' => $currency->id,
            'created_by' => $this->user->id,
        ]);

        $docPurchase = \App\Models\Document::create([
            'company_id' => $this->company->id,
            'document_type_id' => $docType->id,
            'operation' => 'purchase',
            'document_status_id' => $status->id,
            'issue_date' => now()->toDateString(),
            'total' => 1200.0,
            'subtotal' => 1200.0,
            'tax_total' => 0.0,
            'year' => now()->year,
            'number' => 2,
            'series' => 'B',
            'number_serie' => 'B-000002',
            'currency_id' => $currency->id,
            'created_by' => $this->user->id,
        ]);

        // Record payments
        \App\Models\DocumentPayment::create([
            'document_id' => $docSale->id,
            'company_id' => $this->company->id,
            'amount' => 2000.0,
            'payment_date' => now()->toDateString(),
            'created_by' => $this->user->id,
        ]);

        \App\Models\DocumentPayment::create([
            'document_id' => $docPurchase->id,
            'company_id' => $this->company->id,
            'amount' => 1200.0,
            'payment_date' => now()->toDateString(),
            'created_by' => $this->user->id,
        ]);

        $response = $this->getJson('/api/dashboard/sales-purchases');

        $response->assertStatus(200)
            ->assertJsonStructure(['summary'])
            ->assertJsonCount(12, 'summary');

        // Check latest month values
        $summary = $response->json('summary');
        $latest = end($summary);
        $this->assertEquals(2000.0, $latest['ventas']);
        $this->assertEquals(1200.0, $latest['compras']);
    }

    public function test_can_get_dashboard_cash_flow_summary(): void
    {
        $currency = \App\Models\Currency::create([
            'code' => 'EUR',
            'name' => 'Euro',
            'symbol' => '€',
            'precision' => 2,
            'active' => true,
        ]);

        $docType = \App\Models\DocumentType::create([
            'name' => 'Invoice',
            'code' => 'INV',
            'module' => 'SALES',
            'is_active' => true,
        ]);

        $status = \App\Models\DocumentStatus::create([
            'name' => 'Issued',
            'key' => 'issued',
        ]);

        $docSale = \App\Models\Document::create([
            'company_id' => $this->company->id,
            'document_type_id' => $docType->id,
            'operation' => 'sale',
            'document_status_id' => $status->id,
            'issue_date' => now()->toDateString(),
            'total' => 2000.0,
            'subtotal' => 2000.0,
            'tax_total' => 0.0,
            'year' => now()->year,
            'number' => 1,
            'series' => 'A',
            'number_serie' => 'A-000001',
            'currency_id' => $currency->id,
            'created_by' => $this->user->id,
        ]);

        $docPurchase = \App\Models\Document::create([
            'company_id' => $this->company->id,
            'document_type_id' => $docType->id,
            'operation' => 'purchase',
            'document_status_id' => $status->id,
            'issue_date' => now()->toDateString(),
            'total' => 1200.0,
            'subtotal' => 1200.0,
            'tax_total' => 0.0,
            'year' => now()->year,
            'number' => 2,
            'series' => 'B',
            'number_serie' => 'B-000002',
            'currency_id' => $currency->id,
            'created_by' => $this->user->id,
        ]);

        // Record payments
        \App\Models\DocumentPayment::create([
            'document_id' => $docSale->id,
            'company_id' => $this->company->id,
            'amount' => 1000.0,
            'payment_date' => now()->toDateString(),
            'created_by' => $this->user->id,
        ]);

        \App\Models\DocumentPayment::create([
            'document_id' => $docPurchase->id,
            'company_id' => $this->company->id,
            'amount' => 400.0,
            'payment_date' => now()->toDateString(),
            'created_by' => $this->user->id,
        ]);

        $response = $this->getJson('/api/dashboard/cash-flow');

        $response->assertStatus(200)
            ->assertJsonStructure(['summary'])
            ->assertJsonCount(12, 'summary');

        // Check latest month values
        $summary = $response->json('summary');
        $latest = end($summary);
        $this->assertEquals(1000.0, $latest['income']);
        $this->assertEquals(400.0, $latest['expense']);
    }
}
