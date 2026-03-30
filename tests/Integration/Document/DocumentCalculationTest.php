<?php

namespace Tests\Integration\Document;

use App\Domain\Entities\Document\DTOs\CreateDocumentData;
use App\Domain\Interfaces\Document\DocumentRepositoryInterface;
use App\Enums\DocumentTypeCode;
use App\Models\Company;
use App\Models\DocumentType;
use App\Models\Partner;
use App\Models\TaxRate;
use App\Models\TaxType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentCalculationTest extends TestCase
{
    use RefreshDatabase;

    private DocumentRepositoryInterface $repository;
    private Company $company;
    private User $user;
    private Partner $partner;
    private TaxRate $tax21;
    private TaxRate $tax10;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = app(DocumentRepositoryInterface::class);

        // Setup basic data
        $this->company = Company::factory()->create();
        $this->user = User::factory()->create([
            'active_company_id' => $this->company->id
        ]);
        
        $this->partner = Partner::factory()->create(['company_id' => $this->company->id]);
        
        $taxType = TaxType::create([
            'company_id' => $this->company->id,
            'name' => 'IVA',
            'code' => 'IVA',
            'description' => 'Impuesto sobre el Valor Añadido',
            'operation' => 'add'
        ]);
        
        $this->tax21 = TaxRate::create([
            'company_id' => $this->company->id,
            'tax_type_id' => $taxType->id,
            'name' => 'IVA 21%',
            'code' => 'IVA21',
            'percentage' => 21,
            'is_active' => true
        ]);

        $this->tax10 = TaxRate::create([
            'company_id' => $this->company->id,
            'tax_type_id' => $taxType->id,
            'name' => 'IVA 10%',
            'code' => 'IVA10',
            'percentage' => 10,
            'is_active' => true
        ]);

        $docType = DocumentType::create([
            'company_id' => $this->company->id,
            'name' => 'Factura de Venta',
            'code' => DocumentTypeCode::INVOICE->value,
            'description' => 'Factura de Venta Estándar',
            'is_active' => true
        ]);
        
        // Create required status for the test
        $status = \App\Models\DocumentStatus::create([
            'company_id' => $this->company->id,
            'document_type_id' => $docType->id,
            'key' => 'draft',
            'name' => 'Borrador',
            'is_active' => true,
            'color' => '#CCCCCC',
            'icon' => 'file'
        ]);

        // Force clearing the status service cache if any, and ensure auth
        $this->actingAs($this->user);
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_calculates_totals_correctly_without_discounts()
    {
        $data = new CreateDocumentData(
            company_id: $this->company->id,
            document_type_code: DocumentTypeCode::INVOICE->value,
            item_type: 'product',
            partner_id: $this->partner->id,
            issue_date: now()->toDateString(),
            lines: [
                [
                    'name' => 'Product 1',
                    'quantity' => 2,
                    'unit_price' => 50.00,
                    'tax_rates' => [$this->tax21->id],
                    'discount_percent' => 0
                ]
            ],
            created_by: $this->user->id
        );

        $document = $this->repository->create(\App\Domain\Entities\Document\Document::create($data));

        $this->assertEquals(100.00, $document->getSubtotal());
        $this->assertEquals(21.00, $document->getTaxTotal());
        $this->assertEquals(121.00, $document->getTotal());
        $this->assertEquals(0.00, $document->getDiscountTotal());
        
        // Check Tax Summary
        $this->assertCount(1, $document->getTaxSummaries());
        $summary = $document->getTaxSummaries()->first();
        $this->assertEquals(100.00, $summary->getBaseAmount());
        $this->assertEquals(21.00, $summary->getTaxAmount());
    }

    #[\PHPUnit\Framework\Attributes\Test]
    public function it_calculates_totals_correctly_with_line_discounts()
    {
        $data = new CreateDocumentData(
            company_id: $this->company->id,
            document_type_code: DocumentTypeCode::INVOICE->value,
            item_type: 'product',
            partner_id: $this->partner->id,
            issue_date: now()->toDateString(),
            lines: [
                [
                    'name' => 'Product Discounted',
                    'quantity' => 1,
                    'unit_price' => 100.00,
                    'tax_rates' => [$this->tax10->id],
                    'discount_percent' => 10 // 10% of 100 = 10.00 discount
                ]
            ],
            created_by: $this->user->id
        );

        $document = $this->repository->create(\App\Domain\Entities\Document\Document::create($data));

        // Subtotal should be Taxable Base (100 - 10 = 90)
        $this->assertEquals(90.00, $document->getSubtotal());
        $this->assertEquals(10.00, $document->getDiscountTotal());
        $this->assertEquals(9.00, $document->getTaxTotal()); // 10% of 90
        $this->assertEquals(99.00, $document->getTotal());
        
        // Check Tax Summary
        $summary = $document->getTaxSummaries()->first();
        $this->assertEquals(90.00, $summary->getBaseAmount());
        $this->assertEquals(9.00, $summary->getTaxAmount());
    }
}
