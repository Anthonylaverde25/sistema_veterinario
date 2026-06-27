<?php

namespace Tests\Feature\StockMovement;

use App\Application\StockMovement\UseCases\RegisterStockMovementUseCase;
use App\Domain\Entities\StockMovement\DTOs\RegisterStockMovementData;
use App\Domain\Enums\StockMovementType;
use App\Models\Company;
use App\Models\Item;
use App\Models\ItemPhysicalProfile;
use App\Models\ItemSerial;
use App\Models\Role;
use App\Models\Store;
use App\Models\Unit;
use App\Models\UnitType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SerializedInventoryTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Company $company;

    private Store $store;

    private Unit $unit;

    private RegisterStockMovementUseCase $registerUseCase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\App\Http\Middleware\IdentifyTenant::class);

        $this->company = Company::factory()->create();
        $role = Role::create(['name' => 'Owner', 'code' => 'owner', 'is_active' => true]);
        $this->user = User::factory()->create(['role_id' => $role->id, 'active_company_id' => $this->company->id]);
        $this->user->companies()->attach($this->company->id);

        $this->store = Store::create([
            'company_id' => $this->company->id,
            'name' => 'Main Store',
            'is_default' => true,
            'is_active' => true,
        ]);

        $unitType = UnitType::create(['company_id' => $this->company->id, 'name' => 'Quantity', 'is_active' => true]);
        $this->unit = Unit::create(['company_id' => $this->company->id, 'unit_type_id' => $unitType->id, 'code' => 'und', 'name' => 'Unit']);

        Sanctum::actingAs($this->user);

        $this->registerUseCase = app(RegisterStockMovementUseCase::class);
    }

    private function createSerializedItem(string $sku, string $procurementType = 'buy'): Item
    {
        $item = Item::create([
            'company_id' => $this->company->id,
            'unit_id' => $this->unit->id,
            'name' => 'Serialized Macbook '.$sku,
            'sku' => $sku,
            'type' => 'physical',
        ]);

        ItemPhysicalProfile::create([
            'item_id' => $item->id,
            'is_inventoriable' => true,
            'has_batches' => false,
            'has_serials' => true,
            'procurement_type' => $procurementType,
        ]);

        return $item;
    }

    public function test_can_create_serialized_item_with_flags()
    {
        $item = $this->createSerializedItem('MB-M5-001');

        $this->assertDatabaseHas('item_physical_profiles', [
            'item_id' => $item->id,
            'has_serials' => true,
            'procurement_type' => 'buy',
        ]);
    }

    public function test_entry_stock_with_serial_numbers()
    {
        $item = $this->createSerializedItem('MB-M5-002');
        $serials = ['SN-001', 'SN-002', 'SN-003'];

        $data = new RegisterStockMovementData(
            item_id: $item->id,
            destination_store_id: $this->store->id,
            quantity: 3.0,
            type: StockMovementType::ENTRY,
            reason: 'purchase',
            user_id: $this->user->id,
            serial_numbers: $serials
        );

        $this->registerUseCase->execute($data);

        // Verify general stock aggregate increased
        $this->assertDatabaseHas('inventory_stock', [
            'item_id' => $item->id,
            'store_id' => $this->store->id,
            'quantity_on_hand' => 3.0,
        ]);

        // Verify serials created
        foreach ($serials as $serial) {
            $this->assertDatabaseHas('item_serials', [
                'item_id' => $item->id,
                'serial_number' => $serial,
                'store_id' => $this->store->id,
                'status' => 'available',
            ]);
        }
    }

    public function test_entry_stock_diferred_serialization_buy()
    {
        $item = $this->createSerializedItem('MB-M5-003', 'buy');

        $data = new RegisterStockMovementData(
            item_id: $item->id,
            destination_store_id: $this->store->id,
            quantity: 5.0,
            type: StockMovementType::ENTRY,
            reason: 'purchase',
            user_id: $this->user->id,
            serial_numbers: [] // No serials provided (Deferred)
        );

        $this->registerUseCase->execute($data);

        // Physical stock should be 5
        $this->assertDatabaseHas('inventory_stock', [
            'item_id' => $item->id,
            'store_id' => $this->store->id,
            'quantity_on_hand' => 5.0,
        ]);

        // No serials created
        $this->assertEquals(0, ItemSerial::where('item_id', $item->id)->count());

        // Check availability via API controller simulation logic
        $response = $this->getJson("/api/items/{$item->id}/stock-availability?store_id={$this->store->id}&quantity=1");
        $response->assertStatus(200);

        // Available stock should be min(5, 0) = 0
        $this->assertEquals(0.0, $response->json('available_stock'));
        $this->assertTrue($response->json('is_insufficient'));
    }

    public function test_entry_stock_auto_generation_make()
    {
        $item = $this->createSerializedItem('MB-M5-004', 'make');

        $data = new RegisterStockMovementData(
            item_id: $item->id,
            destination_store_id: $this->store->id,
            quantity: 2.0,
            type: StockMovementType::ENTRY,
            reason: 'manufacturing',
            user_id: $this->user->id,
            serial_numbers: [] // No serials provided (Auto-generate since procurement is 'make')
        );

        $this->registerUseCase->execute($data);

        // Verification of auto-generated serials format: [SKU]-[YYYYMM]-0001
        $date = now()->format('Ym');
        $expectedSerial1 = "MBM5004-{$date}-0001";
        $expectedSerial2 = "MBM5004-{$date}-0002";

        $this->assertDatabaseHas('item_serials', [
            'item_id' => $item->id,
            'serial_number' => $expectedSerial1,
            'store_id' => $this->store->id,
            'status' => 'available',
        ]);

        $this->assertDatabaseHas('item_serials', [
            'item_id' => $item->id,
            'serial_number' => $expectedSerial2,
            'store_id' => $this->store->id,
            'status' => 'available',
        ]);
    }

    public function test_exit_stock_standard_verification()
    {
        $item = $this->createSerializedItem('MB-M5-005');

        // Setup initial stock of 2 items with serials
        $entryData = new RegisterStockMovementData(
            item_id: $item->id,
            destination_store_id: $this->store->id,
            quantity: 2.0,
            type: StockMovementType::ENTRY,
            reason: 'purchase',
            user_id: $this->user->id,
            serial_numbers: ['SN-X-01', 'SN-X-02']
        );
        $this->registerUseCase->execute($entryData);

        // Perform exit of 1 item with serial
        $exitData = new RegisterStockMovementData(
            item_id: $item->id,
            source_store_id: $this->store->id,
            quantity: 1.0,
            type: StockMovementType::EXIT,
            reason: 'sale',
            user_id: $this->user->id,
            serial_numbers: ['SN-X-02']
        );
        $this->registerUseCase->execute($exitData);

        // General stock decreases to 1
        $this->assertDatabaseHas('inventory_stock', [
            'item_id' => $item->id,
            'store_id' => $this->store->id,
            'quantity_on_hand' => 1.0,
        ]);

        // SN-X-02 should be sold
        $this->assertDatabaseHas('item_serials', [
            'item_id' => $item->id,
            'serial_number' => 'SN-X-02',
            'store_id' => null,
            'status' => 'sold',
        ]);

        // SN-X-01 remains available
        $this->assertDatabaseHas('item_serials', [
            'item_id' => $item->id,
            'serial_number' => 'SN-X-01',
            'store_id' => $this->store->id,
            'status' => 'available',
        ]);
    }

    public function test_exit_stock_on_the_fly_registration()
    {
        $item = $this->createSerializedItem('MB-M5-006');

        // Setup initial stock without serials (Deferred)
        $entryData = new RegisterStockMovementData(
            item_id: $item->id,
            destination_store_id: $this->store->id,
            quantity: 3.0,
            type: StockMovementType::ENTRY,
            reason: 'purchase',
            user_id: $this->user->id,
            serial_numbers: []
        );
        $this->registerUseCase->execute($entryData);

        // Perform exit of 1 item using a new on-the-fly serial
        $exitData = new RegisterStockMovementData(
            item_id: $item->id,
            source_store_id: $this->store->id,
            quantity: 1.0,
            type: StockMovementType::EXIT,
            reason: 'sale',
            user_id: $this->user->id,
            serial_numbers: ['SN-FLY-01']
        );
        $this->registerUseCase->execute($exitData);

        // Stock goes down to 2
        $this->assertDatabaseHas('inventory_stock', [
            'item_id' => $item->id,
            'store_id' => $this->store->id,
            'quantity_on_hand' => 2.0,
        ]);

        // Serial should be registered directly as sold
        $this->assertDatabaseHas('item_serials', [
            'item_id' => $item->id,
            'serial_number' => 'SN-FLY-01',
            'store_id' => null,
            'status' => 'sold',
        ]);
    }

    public function test_transfer_serials()
    {
        $item = $this->createSerializedItem('MB-M5-007');

        $destinationStore = Store::create([
            'company_id' => $this->company->id,
            'name' => 'Secondary Store',
            'is_default' => false,
            'is_active' => true,
        ]);

        // Setup stock in Main Store
        $entryData = new RegisterStockMovementData(
            item_id: $item->id,
            destination_store_id: $this->store->id,
            quantity: 2.0,
            type: StockMovementType::ENTRY,
            reason: 'purchase',
            user_id: $this->user->id,
            serial_numbers: ['SN-T-01', 'SN-T-02']
        );
        $this->registerUseCase->execute($entryData);

        // Transfer 1 serial to Secondary Store
        $transferData = new RegisterStockMovementData(
            item_id: $item->id,
            source_store_id: $this->store->id,
            destination_store_id: $destinationStore->id,
            quantity: 1.0,
            type: StockMovementType::TRANSFER,
            reason: 'internal transfer',
            user_id: $this->user->id,
            serial_numbers: ['SN-T-01']
        );
        $this->registerUseCase->execute($transferData);

        // Main Store stock goes to 1
        $this->assertDatabaseHas('inventory_stock', [
            'item_id' => $item->id,
            'store_id' => $this->store->id,
            'quantity_on_hand' => 1.0,
        ]);

        // Secondary Store stock goes to 1
        $this->assertDatabaseHas('inventory_stock', [
            'item_id' => $item->id,
            'store_id' => $destinationStore->id,
            'quantity_on_hand' => 1.0,
        ]);

        // SN-T-01 moved to Secondary Store
        $this->assertDatabaseHas('item_serials', [
            'item_id' => $item->id,
            'serial_number' => 'SN-T-01',
            'store_id' => $destinationStore->id,
            'status' => 'available',
        ]);

        // SN-T-02 remains in Main Store
        $this->assertDatabaseHas('item_serials', [
            'item_id' => $item->id,
            'serial_number' => 'SN-T-02',
            'store_id' => $this->store->id,
            'status' => 'available',
        ]);
    }

    public function test_pending_serialization_endpoint()
    {
        // 1. Create serialized item (procurement: buy)
        $item = $this->createSerializedItem('MB-M5-006', 'buy');

        // 2. Perform deferred entry of 3 units
        $entryData = new RegisterStockMovementData(
            item_id: $item->id,
            destination_store_id: $this->store->id,
            quantity: 3.0,
            type: StockMovementType::ENTRY,
            reason: 'purchase',
            user_id: $this->user->id,
            serial_numbers: [] // No serials
        );
        $this->registerUseCase->execute($entryData);

        // 3. Make request to GET /api/items/pending-serialization
        $response = $this->getJson('/api/items/pending-serialization');
        $response->assertStatus(200);

        // 4. Verify item exists in response with pending_count = 3
        $response->assertJsonPath('pending_items.0.id', $item->id);
        $response->assertJsonPath('pending_items.0.pending_count', 3);
        $response->assertJsonPath('pending_items.0.serials_count', 0);
    }

    public function test_cancellation_and_technical_review_workflow()
    {
        // 1. Setup: Seed Document dependencies
        $this->seed(\Database\Seeders\DocumentStatusSeeder::class);
        $this->seed(\Database\Seeders\DocumentTypeSeeder::class);
        $this->seed(\Database\Seeders\CancellationReasonSeeder::class);
        $this->seed(\Database\Seeders\RectificationTypeSeeder::class);
        $this->seed(\Database\Seeders\RectificationModalitySeeder::class);
        $this->seed(\Database\Seeders\ItemReturnReasonSeeder::class);

        // Ensure Document Statuses are attached to relevant Document Types
        $allStatuses = \App\Models\DocumentStatus::all();
        \App\Models\DocumentType::all()->each(function ($type) use ($allStatuses) {
            $type->statuses()->sync($allStatuses->pluck('id'));
        });

        // 2. Create physical serial item
        $item = $this->createSerializedItem('MB-TEST-RMA');

        // 3. Create initial inventory entry with serial
        $entryData = new RegisterStockMovementData(
            item_id: $item->id,
            destination_store_id: $this->store->id,
            quantity: 1.0,
            type: StockMovementType::ENTRY,
            reason: 'purchase',
            user_id: $this->user->id,
            serial_numbers: ['SN-TEST-RMA']
        );
        $this->registerUseCase->execute($entryData);

        // Confirm serial is available in database
        $this->assertDatabaseHas('item_serials', [
            'item_id' => $item->id,
            'serial_number' => 'SN-TEST-RMA',
            'store_id' => $this->store->id,
            'status' => 'available',
        ]);

        // 4. Create an Invoice to sell this item
        $partner = \App\Models\Partner::factory()->create(['company_id' => $this->company->id]);
        \App\Models\Currency::factory()->create(['id' => 1]);
        $issuedStatus = \App\Models\DocumentStatus::where('key', 'issued')->first();

        $invoice = \App\Models\Document::create([
            'company_id' => $this->company->id,
            'document_type_id' => \App\Models\DocumentType::where('code', 'INV')->first()->id,
            'partner_id' => $partner->id,
            'document_status_id' => $issuedStatus->id,
            'currency_id' => 1,
            'operation' => 'sale',
            'issue_date' => now()->toDateString(),
            'created_by' => $this->user->id,
        ]);

        $invoiceLine = \App\Models\DocumentLine::create([
            'document_id' => $invoice->id,
            'item_id' => $item->id,
            'name' => 'Macbook Test',
            'quantity' => 1,
            'unit_price' => 1000,
            'line_subtotal' => 1000,
            'line_taxable_base' => 1000,
            'line_total' => 1000,
            'store_id' => $this->store->id,
            'meta' => ['serial_numbers' => ['SN-TEST-RMA']],
        ]);

        // Trigger exit stock movement manually
        $stockService = app(\App\Application\Document\Services\DocumentStockService::class);
        $stockService->handleStockImpact($invoice);

        // Verify serial status is 'sold'
        $this->assertDatabaseHas('item_serials', [
            'item_id' => $item->id,
            'serial_number' => 'SN-TEST-RMA',
            'store_id' => null,
            'status' => 'sold',
        ]);

        // 5. Setup number series for Credit Note (CRN)
        $crnSeries = \App\Models\NumberSeries::create([
            'company_id' => $this->company->id,
            'document_type_id' => \App\Models\DocumentType::where('code', 'CRN')->first()->id,
            'serie' => 'RECT',
            'year' => date('Y'),
            'current_number' => 0,
        ]);

        $reason = \App\Models\CancellationReason::first();
        $rectType = \App\Models\RectificationType::first();
        $modality = \App\Models\RectificationModality::first();

        $payload = [
            'number_series_id' => $crnSeries->id,
            'reason_id' => $reason->id,
            'rectification_type_id' => $rectType->id,
            'rectification_modality_id' => $modality->id,
            'user_note' => 'Cliente indica pantalla rayada',
        ];

        // Action: Rectify the invoice to generate CRN
        $response = $this->postJson("/api/documents/{$invoice->id}/rectify", $payload);
        $response->assertStatus(201);
        $crnId = $response->json('data.id');

        // Assert: Invoice is cancelled
        $invoice->refresh();
        $this->assertEquals('cancelled', $invoice->status->key);

        // Assert: Serial is now in status 'under_review' and has store_id restored
        $this->assertDatabaseHas('item_serials', [
            'item_id' => $item->id,
            'serial_number' => 'SN-TEST-RMA',
            'store_id' => $this->store->id,
            'status' => 'under_review',
        ]);

        // Assert: Entry in item_serial_returns exists with is_processed = false
        $this->assertDatabaseHas('item_serial_returns', [
            'document_id' => $crnId,
            'is_processed' => false,
        ]);

        $serialReturn = \App\Models\ItemSerialReturn::where('document_id', $crnId)->first();
        $this->assertNotNull($serialReturn);

        // 6. Test GET /api/serial-returns list
        $listResponse = $this->getJson('/api/serial-returns?is_processed=false');
        $listResponse->assertStatus(200);
        $listResponse->assertJsonCount(1, 'returns');

        // Test GET /api/item-return-reasons list
        $reasonsResponse = $this->getJson('/api/item-return-reasons');
        $reasonsResponse->assertStatus(200);
        $reasonsResponse->assertJsonCount(5, 'reasons');

        $returnReason = \App\Models\ItemReturnReason::first();

        // 7. Test POST /api/serial-returns/{id}/process (Approve)
        $processPayload = [
            'decision' => 'approve',
            'item_return_reason_id' => $returnReason->id,
            'technical_notes' => 'El equipo enciende bien, se limpia y se reingresa.',
        ];
        $processResponse = $this->postJson("/api/serial-returns/{$serialReturn->id}/process", $processPayload);
        $processResponse->assertStatus(200);

        // Assert: Serial is now 'available'
        $this->assertDatabaseHas('item_serials', [
            'item_id' => $item->id,
            'serial_number' => 'SN-TEST-RMA',
            'status' => 'available',
        ]);

        // Assert: Return log is processed
        $this->assertDatabaseHas('item_serial_returns', [
            'id' => $serialReturn->id,
            'is_processed' => true,
            'item_return_reason_id' => $returnReason->id,
            'technical_notes' => 'El equipo enciende bien, se limpia y se reingresa.',
        ]);
    }

    public function test_register_pending_serials_manually()
    {
        // 1. Create serialized item (procurement: buy)
        $item = $this->createSerializedItem('MB-M5-007', 'buy');

        // 2. Perform deferred entry of 2 units (no serials)
        $entryData = new RegisterStockMovementData(
            item_id: $item->id,
            destination_store_id: $this->store->id,
            quantity: 2.0,
            type: StockMovementType::ENTRY,
            reason: 'purchase',
            user_id: $this->user->id,
            serial_numbers: []
        );
        $this->registerUseCase->execute($entryData);

        // 3. Register serial numbers manually via POST endpoint
        $payload = [
            'store_id' => $this->store->id,
            'serial_numbers' => ['SN-MANUAL-1', 'SN-MANUAL-2'],
        ];

        $response = $this->postJson("/api/items/{$item->id}/register-serials", $payload);
        $response->assertStatus(200);

        // 4. Assert: Serials are created and marked 'available'
        $this->assertDatabaseHas('item_serials', [
            'item_id' => $item->id,
            'serial_number' => 'SN-MANUAL-1',
            'store_id' => $this->store->id,
            'status' => 'available',
        ]);
        $this->assertDatabaseHas('item_serials', [
            'item_id' => $item->id,
            'serial_number' => 'SN-MANUAL-2',
            'store_id' => $this->store->id,
            'status' => 'available',
        ]);

        // 5. Assert: Trying to register duplicates fails
        $dupResponse = $this->postJson("/api/items/{$item->id}/register-serials", $payload);
        $dupResponse->assertStatus(422);

        // 6. Assert: Trying to register more serials than pending count fails
        $extraPayload = [
            'store_id' => $this->store->id,
            'serial_numbers' => ['SN-MANUAL-3'],
        ];
        $extraResponse = $this->postJson("/api/items/{$item->id}/register-serials", $extraPayload);
        $extraResponse->assertStatus(422);
    }
}
