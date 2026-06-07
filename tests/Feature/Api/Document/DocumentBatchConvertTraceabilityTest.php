<?php

namespace Tests\Feature\Api\Document;

use App\Models\Company;
use App\Models\Currency;
use App\Models\Document;
use App\Models\DocumentLine;
use App\Models\DocumentStatus;
use App\Models\DocumentType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentBatchConvertTraceabilityTest extends TestCase
{
    use RefreshDatabase;

    private Company $company;

    private User $user;

    private DocumentType $dlvType;

    private DocumentType $invType;

    private DocumentStatus $statusDelivered;

    private DocumentStatus $statusIssued;

    private Currency $currency;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::factory()->create();
        $this->user = User::factory()->create(['active_company_id' => $this->company->id]);
        $this->actingAs($this->user, 'sanctum');

        // Delivery Note Type
        $this->dlvType = DocumentType::factory()->create([
            'module' => 'Sales',
            'code' => 'DLV',
            'name' => 'Albarán de Venta',
        ]);

        // Invoice Type
        $this->invType = DocumentType::factory()->create([
            'module' => 'Sales',
            'code' => 'INV',
            'name' => 'Factura de Venta',
        ]);

        $this->statusDelivered = DocumentStatus::factory()->create([
            'key' => 'delivered',
            'name' => 'Entregado',
        ]);

        $statusInvoiced = DocumentStatus::factory()->create([
            'key' => 'invoiced',
            'name' => 'Facturado',
        ]);

        $this->statusIssued = DocumentStatus::factory()->create([
            'key' => 'issued',
            'name' => 'Emitida',
        ]);

        $this->dlvType->statuses()->attach([$this->statusDelivered->id, $statusInvoiced->id]);
        $this->invType->statuses()->attach([$this->statusIssued->id]);

        $this->currency = Currency::factory()->create(['id' => 1]);

        // Crear caja registradora con sesión activa para el usuario de prueba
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
    }

    public function test_batch_convert_preserves_line_traceability(): void
    {
        // 1. Create two delivery notes with lines
        $dlv1 = Document::factory()->create([
            'company_id' => $this->company->id,
            'document_type_id' => $this->dlvType->id,
            'document_status_id' => $this->statusDelivered->id,
            'currency_id' => $this->currency->id,
            'number_serie' => 'ALB-001',
        ]);

        $dlv2 = Document::factory()->create([
            'company_id' => $this->company->id,
            'document_type_id' => $this->dlvType->id,
            'document_status_id' => $this->statusDelivered->id,
            'currency_id' => $this->currency->id,
            'number_serie' => 'ALB-002',
        ]);

        // Add lines to delivery notes
        DocumentLine::factory()->create([
            'document_id' => $dlv1->id,
            'name' => 'Product A',
            'quantity' => 2,
            'unit_price' => 10,
            'line_subtotal' => 20,
            'line_total' => 20,
        ]);

        DocumentLine::factory()->create([
            'document_id' => $dlv2->id,
            'name' => 'Product B',
            'quantity' => 1,
            'unit_price' => 50,
            'line_subtotal' => 50,
            'line_total' => 50,
        ]);

        // 2. Perform batch conversion via API
        $payload = [
            'source_ids' => [$dlv1->id, $dlv2->id],
            'status_key' => 'issued',
        ];

        $response = $this->postJson('/api/documents/batch-convert', $payload);

        $response->dump();
        $response->assertStatus(201);
        $invoiceId = $response->json('data.id');

        // 3. Verify that the new invoice lines have the correct source_document_id in DB
        $this->assertDatabaseHas('document_lines', [
            'document_id' => $invoiceId,
            'source_document_id' => $dlv1->id,
        ]);

        $this->assertDatabaseHas('document_lines', [
            'document_id' => $invoiceId,
            'source_document_id' => $dlv2->id,
        ]);

        // 4. Verify API Response contains the traceability data
        $response->assertJsonPath('data.lines.0.source_document_id', $dlv1->id);
        $response->assertJsonPath('data.lines.0.source_document_number', $dlv1->number_serie);
        $response->assertJsonPath('data.lines.1.source_document_id', $dlv2->id);
        $response->assertJsonPath('data.lines.1.source_document_number', $dlv2->number_serie);

        // 5. Verify that the source delivery notes are updated to 'invoiced'
        $statusInvoiced = DocumentStatus::where('key', 'invoiced')->first();
        if ($statusInvoiced) {
            $this->assertEquals($statusInvoiced->id, $dlv1->fresh()->document_status_id);
            $this->assertEquals($statusInvoiced->id, $dlv2->fresh()->document_status_id);
        }
    }
}
