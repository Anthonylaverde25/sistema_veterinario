<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Currency;
use App\Models\Document;
use App\Models\DocumentLine;
use App\Models\DocumentType;
use App\Models\TaxRate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentDatabaseTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_persist_a_complex_document_structure()
    {
        $this->seed();

        $company = Company::first();
        $user = User::first();
        $currency = Currency::first();
        $docType = DocumentType::first();
        $status = \App\Models\DocumentStatus::where('key', 'draft')->first();
        $vatRate = TaxRate::whereHas('taxType', fn($q) => $q->where('code', 'vat'))->first();

        // Create a specific document for testing
        $document = Document::create([
            'company_id' => $company->id,
            'document_type_id' => $docType->id,
            'operation' => 'sale',
            'document_status_id' => $status->id,
            'year' => 2026,
            'series' => 'A',
            'number' => 1,
            'number_serie' => 'A-000001',
            'currency_id' => $currency->id,
            'subtotal' => 100,
            'total' => 121,
            'created_by' => $user->id,
        ]);

        $line = $document->lines()->create([
            'name' => 'Test Item',
            'quantity' => 1,
            'unit_price' => 100,
            'line_subtotal' => 100,
            'line_total' => 121,
        ]);

        $line->taxes()->create([
            'tax_rate_id' => $vatRate->id,
            'name' => $vatRate->name,
            'percentage' => $vatRate->percentage,
            'tax_operation' => 'add',
            'base_amount' => 100,
            'tax_amount' => 21,
        ]);

        // Verify relationships
        $this->assertDatabaseHas('documents', ['id' => $document->id, 'document_status_id' => $status->id]);
        $this->assertCount(1, $document->fresh()->lines);
        $this->assertCount(1, $line->fresh()->taxes);
        $this->assertEquals('add', $line->taxes->first()->tax_operation);

        // Verify total number of documents from seeder (50 + our 1)
        $this->assertEquals(51, Document::count());
    }
}
