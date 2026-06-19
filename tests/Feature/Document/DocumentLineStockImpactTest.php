<?php

namespace Tests\Feature\Document;

use App\Models\Company;
use App\Models\CompanySetting;
use App\Models\Currency;
use App\Models\Document;
use App\Models\DocumentStatus;
use App\Models\DocumentType;
use App\Models\InventoryStock;
use App\Models\Item;
use App\Models\ItemPhysicalProfile;
use App\Models\NumberSeries;
use App\Models\Partner;
use App\Models\Store;
use App\Models\Unit;
use App\Models\UnitType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentLineStockImpactTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Company $company;

    private Store $storeA;

    private Store $storeB;

    private Unit $unit;

    private Partner $partner;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::factory()->create();
        $this->user = User::factory()->create(['active_company_id' => $this->company->id]);
        $this->company->users()->attach($this->user->id);

        CompanySetting::create([
            'company_id' => $this->company->id,
            'max_users' => 5,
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

        $this->storeA = Store::create([
            'company_id' => $this->company->id,
            'name' => 'Store A',
            'is_active' => true,
        ]);

        $this->storeB = Store::create([
            'company_id' => $this->company->id,
            'name' => 'Store B',
            'is_active' => true,
        ]);

        $this->partner = Partner::factory()->create(['company_id' => $this->company->id]);
        Currency::factory()->create(['id' => 1]);

        $this->seed(\Database\Seeders\DocumentStatusSeeder::class);
        $this->seed(\Database\Seeders\DocumentTypeSeeder::class);
        $this->seed(\Database\Seeders\CancellationReasonSeeder::class);
        $this->seed(\Database\Seeders\RectificationTypeSeeder::class);
        $this->seed(\Database\Seeders\RectificationModalitySeeder::class);

        // Link statuses to document types for testing
        $allStatuses = DocumentStatus::all();
        DocumentType::all()->each(function ($type) use ($allStatuses) {
            $type->statuses()->sync($allStatuses->pluck('id'));
        });

        $this->actingAs($this->user, 'sanctum');
    }

    /** @test */
    public function it_deducts_stock_from_respective_stores_on_sales_invoice_and_reverts_correctly_on_rectify()
    {
        // 1. Create 2 physical items
        $itemA = Item::create([
            'company_id' => $this->company->id,
            'sku' => 'ITEM-A',
            'name' => 'Item A',
            'type' => 'physical',
            'unit_id' => $this->unit->id,
            'sale_price' => 100,
            'purchase_price' => 50,
            'is_active' => true,
        ]);
        ItemPhysicalProfile::create(['item_id' => $itemA->id, 'is_inventoriable' => true]);

        $itemB = Item::create([
            'company_id' => $this->company->id,
            'sku' => 'ITEM-B',
            'name' => 'Item B',
            'type' => 'physical',
            'unit_id' => $this->unit->id,
            'sale_price' => 200,
            'purchase_price' => 100,
            'is_active' => true,
        ]);
        ItemPhysicalProfile::create(['item_id' => $itemB->id, 'is_inventoriable' => true]);

        // 2. Set initial stocks
        InventoryStock::create([
            'store_id' => $this->storeA->id,
            'item_id' => $itemA->id,
            'quantity_on_hand' => 10.0,
            'quantity_reserved' => 0.0,
        ]);

        InventoryStock::create([
            'store_id' => $this->storeB->id,
            'item_id' => $itemB->id,
            'quantity_on_hand' => 15.0,
            'quantity_reserved' => 0.0,
        ]);

        // 3. Create a Sales Invoice directly (Directly in draft, then transition to issued)
        $payload = [
            'document_type_code' => 'INV',
            'partner_id' => $this->partner->id,
            'issue_date' => now()->toDateString(),
            'currency_id' => 1,
            'status_key' => 'draft',
            'lines' => [
                [
                    'item_id' => $itemA->id,
                    'store_id' => $this->storeA->id,
                    'name' => 'Item A Line',
                    'quantity' => 2.0,
                    'unit_price' => 100.0,
                ],
                [
                    'item_id' => $itemB->id,
                    'store_id' => $this->storeB->id,
                    'name' => 'Item B Line',
                    'quantity' => 3.0,
                    'unit_price' => 200.0,
                ],
            ],
        ];

        // Create in draft status (does not affect stock)
        $response = $this->postJson('/api/documents', $payload);
        $response->assertStatus(201);
        $docId = $response->json('data.id');

        $this->assertDatabaseHas('inventory_stock', [
            'store_id' => $this->storeA->id,
            'item_id' => $itemA->id,
            'quantity_on_hand' => 10.0,
        ]);
        $this->assertDatabaseHas('inventory_stock', [
            'store_id' => $this->storeB->id,
            'item_id' => $itemB->id,
            'quantity_on_hand' => 15.0,
        ]);

        // Emit the document (should trigger stock deduction)
        $updatePayload = [
            'status_key' => 'issued',
        ];
        $updateResponse = $this->patchJson("/api/documents/{$docId}", $updatePayload);
        $updateResponse->assertStatus(200);

        // Verify stock has decremented
        $this->assertDatabaseHas('inventory_stock', [
            'store_id' => $this->storeA->id,
            'item_id' => $itemA->id,
            'quantity_on_hand' => 8.0,
        ]);
        $this->assertDatabaseHas('inventory_stock', [
            'store_id' => $this->storeB->id,
            'item_id' => $itemB->id,
            'quantity_on_hand' => 12.0,
        ]);

        // Verify stock movement logs
        $this->assertDatabaseHas('stock_movements', [
            'item_id' => $itemA->id,
            'source_store_id' => $this->storeA->id,
            'destination_store_id' => null,
            'quantity' => 2.0,
            'type' => 'exit',
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'item_id' => $itemB->id,
            'source_store_id' => $this->storeB->id,
            'destination_store_id' => null,
            'quantity' => 3.0,
            'type' => 'exit',
        ]);

        // 4. Setup number series for Credit Note (CRN)
        $crnSeries = NumberSeries::create([
            'company_id' => $this->company->id,
            'document_type_id' => DocumentType::where('code', 'CRN')->first()->id,
            'serie' => 'RECT',
            'year' => date('Y'),
            'current_number' => 0,
        ]);

        $reason = \App\Models\CancellationReason::first();
        $type = \App\Models\RectificationType::first();
        $modality = \App\Models\RectificationModality::first();

        // Rectify the invoice (should trigger stock reversal back to origin stores)
        $rectifyPayload = [
            'number_series_id' => $crnSeries->id,
            'reason_id' => $reason->id,
            'rectification_type_id' => $type->id,
            'rectification_modality_id' => $modality->id,
            'user_note' => 'Devolución del cliente',
        ];

        $rectifyResponse = $this->postJson("/api/documents/{$docId}/rectify", $rectifyPayload);
        $rectifyResponse->assertStatus(201);

        // Verify stock is restored
        $this->assertDatabaseHas('inventory_stock', [
            'store_id' => $this->storeA->id,
            'item_id' => $itemA->id,
            'quantity_on_hand' => 10.0,
        ]);
        $this->assertDatabaseHas('inventory_stock', [
            'store_id' => $this->storeB->id,
            'item_id' => $itemB->id,
            'quantity_on_hand' => 15.0,
        ]);

        // Verify reversal stock movements (Entries)
        $this->assertDatabaseHas('stock_movements', [
            'item_id' => $itemA->id,
            'source_store_id' => null,
            'destination_store_id' => $this->storeA->id,
            'quantity' => 2.0,
            'type' => 'entry',
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'item_id' => $itemB->id,
            'source_store_id' => null,
            'destination_store_id' => $this->storeB->id,
            'quantity' => 3.0,
            'type' => 'entry',
        ]);
    }

    /** @test */
    public function it_fails_with_insufficient_stock_exception_listing_alternative_stores()
    {
        // 1. Create a physical item
        $item = Item::create([
            'company_id' => $this->company->id,
            'sku' => 'ITEM-CONF',
            'name' => 'Item Conflict',
            'type' => 'physical',
            'unit_id' => $this->unit->id,
            'sale_price' => 100,
            'purchase_price' => 50,
            'is_active' => true,
        ]);
        ItemPhysicalProfile::create(['item_id' => $item->id, 'is_inventoriable' => true]);

        // Set default store in company settings
        $this->company->settings()->updateOrCreate(
            ['company_id' => $this->company->id],
            ['default_store_id' => $this->storeA->id]
        );

        // Put some stock in Store A (insufficient: 2 units) and Store B (sufficient: 10 units)
        InventoryStock::create([
            'store_id' => $this->storeA->id,
            'item_id' => $item->id,
            'quantity_on_hand' => 2.0,
            'quantity_reserved' => 0.0,
        ]);

        InventoryStock::create([
            'store_id' => $this->storeB->id,
            'item_id' => $item->id,
            'quantity_on_hand' => 10.0,
            'quantity_reserved' => 0.0,
        ]);

        // Create Sales Invoice in draft
        $payload = [
            'document_type_code' => 'INV',
            'partner_id' => $this->partner->id,
            'issue_date' => now()->toDateString(),
            'currency_id' => 1,
            'status_key' => 'draft',
            'lines' => [
                [
                    'item_id' => $item->id,
                    'name' => 'Item Line',
                    'quantity' => 5.0,
                    'unit_price' => 100.0,
                ],
            ],
        ];

        $response = $this->postJson('/api/documents', $payload);
        $response->assertStatus(201);
        $docId = $response->json('data.id');

        // Transition status to issued, which triggers stock impact
        $updatePayload = [
            'status_key' => 'issued',
        ];

        // Should return 422 with stock_conflicts listing alternative stores
        $updateResponse = $this->patchJson("/api/documents/{$docId}", $updatePayload);

        $updateResponse->assertStatus(422);
        $updateResponse->assertJsonStructure([
            'message',
            'errors' => [
                'stock_conflicts' => [
                    '*' => [
                        'line_index',
                        'item_id',
                        'item_name',
                        'requested_quantity',
                        'store_id',
                        'store_name',
                        'available_stock',
                        'alternative_stores' => [
                            '*' => [
                                'store_id',
                                'name',
                                'available_stock',
                            ],
                        ],
                    ],
                ],
            ],
        ]);

        // Verify the values
        $conflict = $updateResponse->json('errors.stock_conflicts.0');
        $this->assertEquals(0, $conflict['line_index']);
        $this->assertEquals($item->id, $conflict['item_id']);
        $this->assertEquals(5.0, $conflict['requested_quantity']);
        $this->assertEquals($this->storeA->id, $conflict['store_id']);
        $this->assertEquals(2.0, $conflict['available_stock']);

        $alternative = $conflict['alternative_stores'][0];
        $this->assertEquals($this->storeB->id, $alternative['store_id']);
        $this->assertEquals('Store B', $alternative['name']);
        $this->assertEquals(10.0, $alternative['available_stock']);
    }

    /** @test */
    public function it_auto_generates_batch_on_purchase_invoice_for_batched_items()
    {
        // 1. Create a physical item with has_batches = true
        $item = Item::create([
            'company_id' => $this->company->id,
            'sku' => 'BATCH-ITEM',
            'name' => 'Batched Item',
            'type' => 'physical',
            'unit_id' => $this->unit->id,
            'sale_price' => 150,
            'purchase_price' => 70,
            'is_active' => true,
        ]);
        ItemPhysicalProfile::create([
            'item_id' => $item->id,
            'is_inventoriable' => true,
            'has_batches' => true,
        ]);

        // 2. Create a Purchase Invoice in draft
        $payload = [
            'document_type_code' => 'PINV', // Purchase Invoice
            'partner_id' => $this->partner->id,
            'issue_date' => now()->toDateString(),
            'currency_id' => 1,
            'status_key' => 'draft',
            'lines' => [
                [
                    'item_id' => $item->id,
                    'store_id' => $this->storeA->id,
                    'name' => 'Batch Line',
                    'quantity' => 10.0,
                    'unit_price' => 70.0,
                    'supplier_batch_number' => 'SUPP-LOT-123',
                    'expiry_date' => '2028-12-31',
                ],
            ],
        ];

        $response = $this->postJson('/api/documents', $payload);
        $response->assertStatus(201);
        $docId = $response->json('data.id');

        // Verify that the batch is not created yet
        $this->assertDatabaseMissing('batches', ['item_id' => $item->id]);

        // 3. Emit the Purchase Invoice (transits to issued status)
        $updatePayload = [
            'status_key' => 'issued',
        ];
        $updateResponse = $this->patchJson("/api/documents/{$docId}", $updatePayload);
        $updateResponse->assertStatus(200);

        // 4. Verify batch was auto-created
        $this->assertDatabaseHas('batches', [
            'item_id' => $item->id,
            'supplier_batch_number' => 'SUPP-LOT-123',
            'expiry_date' => '2028-12-31 00:00:00',
        ]);

        $batch = \App\Models\Batch::where('item_id', $item->id)->first();
        $this->assertNotNull($batch);
        $this->assertNotEmpty($batch->internal_batch_number);

        // Verify document line was updated with the batch_id
        $this->assertDatabaseHas('document_lines', [
            'document_id' => $docId,
            'item_id' => $item->id,
            'batch_id' => $batch->id,
        ]);

        // Verify stock breakdown table inventory_stock_batches was updated
        $this->assertDatabaseHas('inventory_stock_batches', [
            'store_id' => $this->storeA->id,
            'batch_id' => $batch->id,
            'quantity_on_hand' => 10.0,
        ]);

        // Verify stock movement logs have the batch_id
        $this->assertDatabaseHas('stock_movements', [
            'item_id' => $item->id,
            'batch_id' => $batch->id,
            'destination_store_id' => $this->storeA->id,
            'quantity' => 10.0,
            'type' => 'entry',
        ]);
    }
}
