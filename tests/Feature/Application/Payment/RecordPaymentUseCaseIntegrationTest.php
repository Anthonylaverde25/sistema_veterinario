<?php

namespace Tests\Feature\Application\Payment;

use App\Application\Document\UseCases\RecordPaymentUseCase;
use App\Domain\Entities\Payment\DTOs\CreatePaymentData;
use App\Models\Company;
use App\Models\Currency;
use App\Models\Document;
use App\Models\DocumentStatus;
use App\Models\DocumentType;
use App\Models\NumberSeries;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecordPaymentUseCaseIntegrationTest extends TestCase
{
    use RefreshDatabase;

    private Company $company;

    private User $user;

    private DocumentType $docType;

    private DocumentStatus $statusIssued;

    private DocumentStatus $statusPaid;

    private DocumentStatus $statusPartial;

    private NumberSeries $numberSeries;

    protected function setUp(): void
    {
        parent::setUp();

        $this->company = Company::factory()->create();
        $this->user = User::factory()->create(['active_company_id' => $this->company->id]);
        $this->actingAs($this->user);

        // Required for document creation
        $this->docType = DocumentType::factory()->create([
            'module' => 'Sales',
            'code' => 'INV',
        ]);

        $this->statusIssued = DocumentStatus::factory()->create([
            'key' => 'issued',
            'name' => 'Issued',
        ]);

        $this->statusPaid = DocumentStatus::factory()->create([
            'key' => 'collected', // collected for sales
            'name' => 'Collected',
        ]);

        $this->statusPartial = DocumentStatus::factory()->create([
            'key' => 'partially_collected',
            'name' => 'Partially Collected',
        ]);

        $this->docType->statuses()->attach([
            $this->statusIssued->id,
            $this->statusPaid->id,
            $this->statusPartial->id,
        ]);

        $this->numberSeries = NumberSeries::factory()->create([
            'company_id' => $this->company->id,
            'document_type_id' => $this->docType->id,
        ]);

        Currency::factory()->create(['id' => 1]);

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
    }

    public function test_it_records_a_payment_and_updates_document_to_paid(): void
    {
        $document = Document::factory()->create([
            'company_id' => $this->company->id,
            'document_type_id' => $this->docType->id,
            'document_status_id' => $this->statusIssued->id,
            'total' => 100.00,
            'operation' => 'sale',
            'subtotal' => 100.00,
            'tax_total' => 0,
            'currency_id' => 1,
        ]);

        $useCase = app(RecordPaymentUseCase::class);
        $data = new CreatePaymentData(
            amount: 100.00,
            payment_date: now()->format('Y-m-d')
        );

        $useCase->execute($document->id, $data);

        $this->assertDatabaseHas('document_payments', [
            'document_id' => $document->id,
            'amount' => 100.00,
        ]);

        $document->refresh();
        $this->assertEquals($this->statusPaid->id, $document->document_status_id);
    }

    public function test_it_updates_document_to_partially_paid(): void
    {
        $document = Document::factory()->create([
            'company_id' => $this->company->id,
            'document_type_id' => $this->docType->id,
            'document_status_id' => $this->statusIssued->id,
            'total' => 100.00,
            'operation' => 'sale',
            'subtotal' => 100.00,
            'tax_total' => 0,
            'currency_id' => 1,
        ]);

        $useCase = app(RecordPaymentUseCase::class);
        $data = new CreatePaymentData(
            amount: 40.00,
            payment_date: now()->format('Y-m-d')
        );

        $useCase->execute($document->id, $data);

        $document->refresh();
        $this->assertEquals($this->statusPartial->id, $document->document_status_id);
    }
}
