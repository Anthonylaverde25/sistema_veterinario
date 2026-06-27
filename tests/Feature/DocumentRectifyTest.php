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

class DocumentRectifyTest extends TestCase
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
        $this->seed(\Database\Seeders\CancellationReasonSeeder::class);
        $this->seed(\Database\Seeders\RectificationTypeSeeder::class);
        $this->seed(\Database\Seeders\RectificationModalitySeeder::class);

        // Ensure Document Statuses are attached to relevant Document Types
        $allStatuses = DocumentStatus::all();
        DocumentType::all()->each(function ($type) use ($allStatuses) {
            $type->statuses()->sync($allStatuses->pluck('id'));
        });

        $this->actingAs($this->user, 'sanctum');
    }

    /** @test */
    public function it_can_rectify_an_issued_invoice()
    {
        // 1. Setup: Create Partner and Currency
        $partner = Partner::factory()->create(['company_id' => $this->company->id]);
        Currency::factory()->create(['id' => 1]);

        $issuedStatus = DocumentStatus::where('key', 'issued')->first();

        // 2. Create an issued Sales Invoice
        $invoice = Document::create([
            'company_id' => $this->company->id,
            'document_type_id' => DocumentType::where('code', 'INV')->first()->id,
            'partner_id' => $partner->id,
            'document_status_id' => $issuedStatus->id,
            'currency_id' => 1,
            'operation' => 'sale',
            'issue_date' => now()->toDateString(),
            'created_by' => $this->user->id,
        ]);

        DocumentLine::create([
            'document_id' => $invoice->id,
            'name' => 'Product A',
            'quantity' => 2,
            'unit_price' => 150,
            'line_subtotal' => 300,
            'line_taxable_base' => 300,
            'line_total' => 300,
        ]);

        // 3. Setup number series for Credit Note (CRN)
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

        $payload = [
            'number_series_id' => $crnSeries->id,
            'reason_id' => $reason->id,
            'rectification_type_id' => $type->id,
            'rectification_modality_id' => $modality->id,
            'user_note' => 'Cliente solicita devolución total',
        ];

        // 4. Action: Post request to rectify the invoice
        $response = $this->postJson("/api/documents/{$invoice->id}/rectify", $payload);

        // 5. Assertions
        $response->assertStatus(201);

        // The source invoice should now be cancelled
        $invoice->refresh();
        $this->assertEquals('cancelled', $invoice->status->key);

        // A new CRN document should exist in the database
        $rectifiedDocId = $response->json('data.id');
        $this->assertDatabaseHas('documents', [
            'id' => $rectifiedDocId,
            'document_type_id' => DocumentType::where('code', 'CRN')->first()->id,
            'company_id' => $this->company->id,
            'partner_id' => $partner->id,
            'total' => 300.00,
        ]);

        // The link should be registered in document_links
        $this->assertDatabaseHas('document_links', [
            'parent_document_id' => $invoice->id,
            'child_document_id' => $rectifiedDocId,
            'relation_type' => 'rectification',
        ]);
    }

    /** @test */
    public function it_cannot_duplicate_a_credit_note()
    {
        // 1. Setup: Create Partner and Currency
        $partner = Partner::factory()->create(['company_id' => $this->company->id]);
        Currency::factory()->create(['id' => 1]);

        $issuedStatus = DocumentStatus::where('key', 'issued')->first();

        // 2. Create a Credit Note (CRN)
        $creditNote = Document::create([
            'company_id' => $this->company->id,
            'document_type_id' => DocumentType::where('code', 'CRN')->first()->id,
            'partner_id' => $partner->id,
            'document_status_id' => $issuedStatus->id,
            'currency_id' => 1,
            'operation' => 'sale',
            'issue_date' => now()->toDateString(),
            'created_by' => $this->user->id,
        ]);

        // 3. Action: Post request to duplicate the credit note
        $response = $this->postJson("/api/documents/{$creditNote->id}/duplicate");

        // 4. Assertions
        $response->assertStatus(422);
        $response->assertJsonFragment([
            'message' => 'No se pueden duplicar facturas rectificativas o notas de crédito.',
        ]);
    }

    /** @test */
    public function it_cannot_create_a_credit_note_directly()
    {
        $partner = Partner::factory()->create(['company_id' => $this->company->id]);
        Currency::factory()->create(['id' => 1]);

        $payload = [
            'document_type_code' => 'CRN',
            'partner_id' => $partner->id,
            'issue_date' => now()->toDateString(),
            'currency_id' => 1,
            'lines' => [
                [
                    'name' => 'Ad-hoc Item',
                    'quantity' => 1,
                    'unit_price' => 100,
                ],
            ],
        ];

        $response = $this->postJson('/api/documents', $payload);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['document_type_code']);
        $response->assertJsonFragment([
            'errors' => [
                'document_type_code' => [
                    'No se pueden crear ni duplicar facturas rectificativas o notas de crédito directamente.',
                ],
            ],
        ]);
    }

    /** @test */
    public function it_cannot_record_payment_for_a_credit_note()
    {
        // 1. Setup: Create Partner and Currency
        $partner = Partner::factory()->create(['company_id' => $this->company->id]);
        Currency::factory()->create(['id' => 1]);

        $issuedStatus = DocumentStatus::where('key', 'issued')->first();

        // 2. Create a Credit Note (CRN)
        $creditNote = Document::create([
            'company_id' => $this->company->id,
            'document_type_id' => DocumentType::where('code', 'CRN')->first()->id,
            'partner_id' => $partner->id,
            'document_status_id' => $issuedStatus->id,
            'currency_id' => 1,
            'operation' => 'sale',
            'issue_date' => now()->toDateString(),
            'created_by' => $this->user->id,
            'total' => 100,
        ]);

        // 3. Create cash register and open session to satisfy middleware/usecase requirements
        $register = \App\Models\CashRegister::create([
            'company_id' => $this->company->id,
            'name' => 'Main Register',
            'currency_id' => 1,
        ]);
        $register->sessions()->create([
            'opened_at' => now(),
            'opening_balance' => 100,
            'status' => 'open',
            'user_id' => $this->user->id,
            'opened_by_id' => $this->user->id,
        ]);

        $paymentMethod = \App\Models\PaymentMethod::create([
            'company_id' => $this->company->id,
            'name' => 'Efectivo',
            'code' => 'CASH',
            'type' => 'cash',
            'is_active' => true,
        ]);

        // 4. Action: Post request to record payment for the credit note
        $payload = [
            'amount' => 50,
            'payment_date' => now()->toDateString(),
            'payment_method_id' => $paymentMethod->id,
        ];
        $response = $this->postJson("/api/documents/{$creditNote->id}/payments", $payload);

        // 5. Assertions
        $response->assertStatus(422);
        $response->assertJsonFragment([
            'message' => 'No se pueden registrar pagos a facturas rectificativas o notas de crédito.',
        ]);
    }

    /** @test */
    public function it_can_rectify_an_issued_invoice_with_serial_comments()
    {
        // 1. Setup: Create Partner, Currency, and physical serial item
        $partner = Partner::factory()->create(['company_id' => $this->company->id]);
        Currency::factory()->create(['id' => 1]);

        $unitType = \App\Models\UnitType::create(['company_id' => $this->company->id, 'name' => 'Quantity', 'is_active' => true]);
        $unit = \App\Models\Unit::create(['company_id' => $this->company->id, 'unit_type_id' => $unitType->id, 'code' => 'und', 'name' => 'Unit']);

        $item = \App\Models\Item::create([
            'company_id' => $this->company->id,
            'unit_id' => $unit->id,
            'name' => 'Serialized Laptop',
            'sku' => 'LAP-001',
            'type' => 'physical',
        ]);
        \App\Models\ItemPhysicalProfile::create([
            'item_id' => $item->id,
            'is_inventoriable' => true,
            'has_serials' => true,
        ]);

        // Setup store
        $store = \App\Models\Store::create([
            'company_id' => $this->company->id,
            'name' => 'Main Store',
            'is_default' => true,
            'is_active' => true,
        ]);

        // Create active serial
        $serialNum = 'SN-LAP-001';
        $itemSerial = \App\Models\ItemSerial::create([
            'item_id' => $item->id,
            'serial_number' => $serialNum,
            'store_id' => null,
            'status' => 'sold',
        ]);

        $issuedStatus = DocumentStatus::where('key', 'issued')->first();

        // 2. Create an issued Sales Invoice
        $invoice = Document::create([
            'company_id' => $this->company->id,
            'document_type_id' => DocumentType::where('code', 'INV')->first()->id,
            'partner_id' => $partner->id,
            'document_status_id' => $issuedStatus->id,
            'currency_id' => 1,
            'operation' => 'sale',
            'issue_date' => now()->toDateString(),
            'created_by' => $this->user->id,
        ]);

        DocumentLine::create([
            'document_id' => $invoice->id,
            'item_id' => $item->id,
            'name' => 'Serialized Laptop',
            'quantity' => 1,
            'unit_price' => 1000,
            'line_subtotal' => 1000,
            'line_taxable_base' => 1000,
            'line_total' => 1000,
            'store_id' => $store->id,
            'meta' => ['serial_numbers' => [$serialNum]],
        ]);

        // Associate serial sold line to satisfy exit state
        $itemSerial->update(['sale_line_id' => $invoice->lines()->first()->id]);

        // 3. Setup number series for Credit Note (CRN)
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

        $payload = [
            'number_series_id' => $crnSeries->id,
            'reason_id' => $reason->id,
            'rectification_type_id' => $type->id,
            'rectification_modality_id' => $modality->id,
            'user_note' => 'Notas globales',
            'serial_comments' => [
                $serialNum => 'Defectuoso de fábrica en pantalla',
            ],
        ];

        // 4. Action: Post request to rectify the invoice
        $response = $this->postJson("/api/documents/{$invoice->id}/rectify", $payload);

        // 5. Assertions
        $response->assertStatus(201);
        $rectifiedDocId = $response->json('data.id');

        // Check if meta contains serial comments
        $rectLine = \App\Models\DocumentLine::where('document_id', $rectifiedDocId)->first();
        $this->assertNotNull($rectLine);
        $this->assertEquals('Defectuoso de fábrica en pantalla', $rectLine->meta['serial_comments'][$serialNum]);

        // Check if item_serial_returns has custom customer_notes
        $this->assertDatabaseHas('item_serial_returns', [
            'document_id' => $rectifiedDocId,
            'item_serial_id' => $itemSerial->id,
            'customer_notes' => 'Defectuoso de fábrica en pantalla',
            'is_processed' => false,
        ]);
    }
}
