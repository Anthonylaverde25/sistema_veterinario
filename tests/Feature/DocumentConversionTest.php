<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Currency;
use App\Models\Document;
use App\Models\DocumentLine;
use App\Models\DocumentStatus;
use App\Models\DocumentType;
use App\Models\NumberSeries;
use App\Models\Partner;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentConversionTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Company $company;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::factory()->create();
        $this->user = User::factory()->create(['active_company_id' => $this->company->id]);
        $this->company->users()->attach($this->user->id);

        $this->seed(\Database\Seeders\DocumentStatusSeeder::class);
        $this->seed(\Database\Seeders\DocumentTypeSeeder::class);

        // Ensure Document Statuses are attached to relevant Document Types
        $allStatuses = DocumentStatus::all();
        DocumentType::all()->each(function ($type) use ($allStatuses) {
            $type->statuses()->sync($allStatuses->pluck('id'));
        });

        // Crear una caja registradora y abrir sesión para el usuario de prueba
        $register = \App\Models\CashRegister::create([
            'company_id' => $this->company->id,
            'name' => 'Default Register',
            'status' => 'active',
        ]);
        \App\Models\CashRegisterSession::create([
            'cash_register_id' => $register->id,
            'opened_by_id' => $this->user->id,
            'opened_at' => now()->format('Y-m-d H:i:s'),
            'opening_balance' => 0,
            'status' => 'open',
        ]);

        $this->actingAs($this->user, 'sanctum');
    }

    /** @test */
    public function it_can_convert_a_quote_to_delivery_note_partially_by_lines()
    {
        // 1. Setup: Create a Quote with 2 lines
        $partner = Partner::factory()->create(['company_id' => $this->company->id]);
        Currency::factory()->create(['id' => 1]);

        $approvedStatus = DocumentStatus::where('key', 'approved')->first();

        $quote = Document::create([
            'company_id' => $this->company->id,
            'document_type_id' => DocumentType::where('code', 'QUO')->first()->id,
            'partner_id' => $partner->id,
            'document_status_id' => $approvedStatus->id,
            'currency_id' => 1,
            'operation' => 'sale',
            'issue_date' => now()->toDateString(),
        ]);
        $quote->refresh(); // Ensure status relation is loaded properly later if needed

        $line1 = DocumentLine::create([
            'document_id' => $quote->id,
            'name' => 'Product 1',
            'quantity' => 10,
            'unit_price' => 100,
            'line_subtotal' => 1000,
            'line_taxable_base' => 1000,
            'line_total' => 1000,
        ]);

        $line2 = DocumentLine::create([
            'document_id' => $quote->id,
            'name' => 'Product 2',
            'quantity' => 5,
            'unit_price' => 50,
            'line_subtotal' => 250,
            'line_taxable_base' => 250,
            'line_total' => 250,
        ]);

        // 2. Action: Convert partially (only 4 units of line 1)
        $deliverySeries = NumberSeries::create([
            'company_id' => $this->company->id,
            'document_type_id' => DocumentType::where('code', 'DLV')->first()->id,
            'serie' => 'ALB',
            'year' => 2024,
            'current_number' => 0,
        ]);

        $payload = [
            'number_series_id' => $deliverySeries->id,
            'status_key' => 'validated',
            'lines' => [
                [
                    'source_line_id' => $line1->id,
                    'quantity' => 4,
                ],
            ],
        ];

        $response = $this->postJson("/api/documents/{$quote->id}/convert", $payload);

        if ($response->status() === 422) {
            dump($response->json());
        }

        // 3. Assertions
        $response->assertStatus(201);

        $this->assertDatabaseHas('documents', [
            'id' => $response->json('data.id'),
            'document_type_id' => DocumentType::where('code', 'DLV')->first()->id,
        ]);

        $newDoc = Document::find($response->json('data.id'));
        $this->assertTrue($newDoc->predecessors->contains($quote->id));
        $this->assertEquals(1, $newDoc->predecessors->count(), 'Duplicates found in predecessors collection');

        // Check source document status and line progress
        $quote->refresh();
        $this->assertEquals('partially_converted', $quote->status->key);

        $line1->refresh();
        $this->assertEquals(4, $line1->processed_quantity);

        $line2->refresh();
        $this->assertEquals(0, $line2->processed_quantity);
    }

    /** @test */
    public function it_can_convert_a_sales_delivery_note_partially_to_invoice()
    {
        // 1. Setup: Create a DLV with 2 lines
        $partner = Partner::factory()->create(['company_id' => $this->company->id]);
        Currency::factory()->create(['id' => 1]);

        $delivery = Document::create([
            'company_id' => $this->company->id,
            'document_type_id' => DocumentType::where('code', 'DLV')->first()->id,
            'partner_id' => $partner->id,
            'document_status_id' => DocumentStatus::where('key', 'delivered')->first()->id,
            'currency_id' => 1,
            'operation' => 'sale',
            'issue_date' => now()->toDateString(),
        ]);

        $line1 = DocumentLine::create([
            'document_id' => $delivery->id,
            'name' => 'L1',
            'quantity' => 10,
            'unit_price' => 100,
            'line_subtotal' => 1000, 'line_taxable_base' => 1000, 'line_total' => 1000,
        ]);

        // 2. Action: Partial Invoice (only 5 units)
        $invoiceSeries = NumberSeries::create([
            'company_id' => $this->company->id,
            'document_type_id' => DocumentType::where('code', 'INV')->first()->id,
            'serie' => 'FAC-P',
            'year' => 2024,
            'current_number' => 0,
        ]);

        $payload = [
            'number_series_id' => $invoiceSeries->id,
            'status_key' => 'issued',
            'lines' => [['source_line_id' => $line1->id, 'quantity' => 5]],
        ];

        $response = $this->postJson("/api/documents/{$delivery->id}/convert", $payload);

        // 3. Assertions
        $response->assertStatus(201);
        $delivery->refresh();
        $this->assertEquals('pending_invoice', $delivery->status->key);
    }

    /** @test */
    public function it_can_convert_a_delivery_note_to_invoice_fully()
    {
        // 1. Setup: Create a Delivery Note (DLV)
        $partner = Partner::factory()->create(['company_id' => $this->company->id]);
        Currency::factory()->create(['id' => 1]);

        $deliveredStatus = DocumentStatus::where('key', 'delivered')->first();

        $delivery = Document::create([
            'company_id' => $this->company->id,
            'document_type_id' => DocumentType::where('code', 'DLV')->first()->id,
            'partner_id' => $partner->id,
            'document_status_id' => $deliveredStatus->id,
            'currency_id' => 1,
            'operation' => 'sale',
            'issue_date' => now()->toDateString(),
        ]);
        $delivery->refresh();

        DocumentLine::create([
            'document_id' => $delivery->id,
            'name' => 'Service 1',
            'quantity' => 1,
            'unit_price' => 500,
            'line_subtotal' => 500,
            'line_taxable_base' => 500,
            'line_total' => 500,
        ]);

        // 2. Action: Full conversion to Invoice (INV)
        $invoiceSeries = NumberSeries::create([
            'company_id' => $this->company->id,
            'document_type_id' => DocumentType::where('code', 'INV')->first()->id,
            'serie' => 'FAC',
            'year' => 2024,
            'current_number' => 0,
        ]);

        $payload = [
            'number_series_id' => $invoiceSeries->id,
            'status_key' => 'issued',
        ];

        $response = $this->postJson("/api/documents/{$delivery->id}/convert", $payload);

        // 3. Assertions
        $response->assertStatus(201);

        $delivery->refresh();
        $this->assertEquals('invoiced', $delivery->status->key);

        $lines = $delivery->lines;
        foreach ($lines as $line) {
            $this->assertEquals($line->quantity, $line->processed_quantity);
        }
    }

    /** @test */
    public function it_transfers_payments_when_converting_a_ticket_to_invoice()
    {
        // 1. Setup: Create a POS Ticket (TKT)
        $partner = Partner::factory()->create(['company_id' => $this->company->id]);
        Currency::factory()->create(['id' => 1]);

        $paymentMethod = \App\Models\PaymentMethod::create([
            'company_id' => $this->company->id,
            'name' => 'Cash',
            'type' => 'cash',
        ]);

        $ticket = Document::create([
            'company_id' => $this->company->id,
            'document_type_id' => DocumentType::where('code', 'TKT')->first()->id,
            'partner_id' => $partner->id,
            'document_status_id' => DocumentStatus::where('key', 'issued')->first()->id,
            'currency_id' => 1,
            'operation' => 'sale',
            'issue_date' => now()->toDateString(),
        ]);
        $ticket->refresh();

        DocumentLine::create([
            'document_id' => $ticket->id,
            'name' => 'POS Item',
            'quantity' => 1,
            'unit_price' => 50,
            'line_subtotal' => 50,
            'line_taxable_base' => 50,
            'line_total' => 50,
        ]);

        // Record a payment for the Ticket (as POS Checkout does)
        $ticket->payments()->create([
            'company_id' => $this->company->id,
            'amount' => 50.00,
            'payment_date' => now()->toDateString(),
            'payment_method_id' => $paymentMethod->id,
            'reference' => 'POS Ticket Payment',
            'notes' => 'Cobro automático desde terminal POS.',
            'created_by' => $this->user->id,
        ]);

        // Verify the payment exists on the ticket
        $this->assertEquals(50.00, $ticket->payments()->sum('amount'));

        // 2. Action: Convert the ticket to Invoice (INV)
        $invoiceSeries = NumberSeries::create([
            'company_id' => $this->company->id,
            'document_type_id' => DocumentType::where('code', 'INV')->first()->id,
            'serie' => 'FAC',
            'year' => 2024,
            'current_number' => 0,
        ]);

        $payload = [
            'number_series_id' => $invoiceSeries->id,
            'status_key' => 'issued',
        ];

        $response = $this->postJson("/api/documents/{$ticket->id}/convert", $payload);

        // 3. Assertions
        $response->assertStatus(201);

        // Ticket origin should be 'invoiced'
        $ticket->refresh();
        $this->assertEquals('invoiced', $ticket->status->key);

        // The Invoice should be created and marked as 'collected' (paid)
        $invoiceId = $response->json('data.id');
        $invoice = Document::findOrFail($invoiceId);
        $this->assertEquals('collected', $invoice->status->key);

        // Verify database: the payment has been transferred to the invoice, NOT duplicated
        $this->assertDatabaseCount('document_payments', 1);
        $this->assertDatabaseHas('document_payments', [
            'document_id' => $invoiceId,
            'amount' => 50.00,
        ]);

        // The ticket should now have 0 payments in database
        $this->assertEquals(0, $ticket->payments()->count());
    }

    /** @test */
    public function test_conversion_preserves_serial_numbers_and_metadata()
    {
        // 1. Setup: Create Store, Unit, and Serialized Item
        $store = \App\Models\Store::create([
            'company_id' => $this->company->id,
            'name' => 'Test Store',
            'is_default' => true,
            'is_active' => true,
        ]);
        $unitType = \App\Models\UnitType::create(['company_id' => $this->company->id, 'name' => 'Quantity', 'is_active' => true]);
        $unit = \App\Models\Unit::create(['company_id' => $this->company->id, 'unit_type_id' => $unitType->id, 'code' => 'und', 'name' => 'Unit']);

        $item = \App\Models\Item::create([
            'company_id' => $this->company->id,
            'unit_id' => $unit->id,
            'name' => 'Macbook Pro M5',
            'sku' => 'MB-M5-TEST',
            'type' => 'physical',
        ]);
        \App\Models\ItemPhysicalProfile::create([
            'item_id' => $item->id,
            'is_inventoriable' => true,
            'has_batches' => false,
            'has_serials' => true,
            'procurement_type' => 'buy',
        ]);

        $partner = Partner::factory()->create(['company_id' => $this->company->id]);
        $currency = Currency::factory()->create(['id' => 1]);

        $pquoType = DocumentType::where('code', 'PQUO')->first();
        $approvedStatus = DocumentStatus::where('key', 'approved')->first();

        // 2. Create Purchase Quote (PQUO) with serials in line meta
        $pquo = Document::create([
            'company_id' => $this->company->id,
            'document_type_id' => $pquoType->id,
            'partner_id' => $partner->id,
            'document_status_id' => $approvedStatus->id,
            'currency_id' => $currency->id,
            'operation' => 'purchase',
            'issue_date' => now()->toDateString(),
        ]);

        $line = DocumentLine::create([
            'document_id' => $pquo->id,
            'item_id' => $item->id,
            'name' => 'Macbook Pro M5',
            'quantity' => 2,
            'unit_price' => 1200,
            'line_subtotal' => 2400,
            'line_taxable_base' => 2400,
            'line_total' => 2400,
            'store_id' => $store->id,
            'meta' => [
                'serial_numbers' => ['SN-M5-001', 'SN-M5-002'],
            ],
        ]);

        // 3. Convert PQUO -> PDLV (Purchase Delivery Note) with 'received' status
        $pdlvSeries = NumberSeries::create([
            'company_id' => $this->company->id,
            'document_type_id' => DocumentType::where('code', 'PDLV')->first()->id,
            'serie' => 'ALBC',
            'year' => 2026,
            'current_number' => 0,
        ]);

        $payload = [
            'number_series_id' => $pdlvSeries->id,
            'status_key' => 'received',
        ];

        $response = $this->postJson("/api/documents/{$pquo->id}/convert", $payload);

        // 4. Assertions
        $response->assertStatus(201);
        $newDocId = $response->json('data.id');

        // Check that the new document is a PDLV (Purchase Delivery Note)
        $this->assertDatabaseHas('documents', [
            'id' => $newDocId,
            'document_type_id' => DocumentType::where('code', 'PDLV')->first()->id,
        ]);

        // Verify that the new document line has the copied meta and store_id
        $this->assertDatabaseHas('document_lines', [
            'document_id' => $newDocId,
            'item_id' => $item->id,
            'store_id' => $store->id,
            'meta' => json_encode([
                'serial_numbers' => ['SN-M5-001', 'SN-M5-002'],
            ]),
        ]);

        // Verify that stock is updated in inventory_stock
        $this->assertDatabaseHas('inventory_stock', [
            'item_id' => $item->id,
            'store_id' => $store->id,
            'quantity_on_hand' => 2.0,
        ]);

        // Verify that the serial numbers are created in the database and linked
        $this->assertDatabaseHas('item_serials', [
            'item_id' => $item->id,
            'store_id' => $store->id,
            'serial_number' => 'SN-M5-001',
            'status' => 'available',
        ]);
        $this->assertDatabaseHas('item_serials', [
            'item_id' => $item->id,
            'store_id' => $store->id,
            'serial_number' => 'SN-M5-002',
            'status' => 'available',
        ]);
    }
}
