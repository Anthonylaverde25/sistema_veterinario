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
}
