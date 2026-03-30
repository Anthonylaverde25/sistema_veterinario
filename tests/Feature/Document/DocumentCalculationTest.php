<?php

namespace Tests\Feature\Document;

use App\Models\Company;
use App\Models\Document;
use App\Models\DocumentType;
use App\Models\Item;
use App\Models\Partner;
use App\Models\TaxRate;
use App\Models\TaxType;
use App\Models\Unit;
use App\Models\User;
use App\Infrastructure\Persistence\Services\DocumentLineProcessor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentCalculationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
    }

    /** @test */
    public function it_calculates_document_totals_correctly_with_mixed_taxes_and_discounts()
    {
        // 1. Setup Base Data
        $company = Company::first();
        $user = User::factory()->create(['active_company_id' => $company->id]);
        $partner = Partner::factory()->create(['company_id' => $company->id]);
        $documentType = DocumentType::where('code', 'INV')->first();
        $unit = Unit::where('company_id', $company->id)->first();
        
        $item = Item::factory()->create([
            'company_id' => $company->id,
            'sku' => 'TEST-SKU-001',
            'name' => 'Original Item Name',
            'unit_id' => $unit->id,
        ]);

        // 2. Setup Specific Tax Rates
        $iva21 = TaxRate::where('name', 'like', '%IVA 21%')->first();
        $re14 = TaxRate::where('name', 'like', '%RE 1.4%')->first();
        
        // Ensure we have a withholding tax rate
        $withholdingType = TaxType::where('code', 'withholding')->first();
        $irpf15 = TaxRate::firstOrCreate([
            'company_id' => $company->id,
            'name' => 'IRPF 15%',
        ], [
            'tax_type_id' => $withholdingType->id,
            'percentage' => 15.00,
            'is_active' => true,
        ]);

        // 3. Create Document
        $document = Document::create([
            'company_id' => $company->id,
            'document_type_id' => $documentType->id,
            'partner_id' => $partner->id,
            'currency_id' => 1,
            'exchange_rate' => 1,
            'created_by' => $user->id,
            'subtotal' => 0,
            'discount_total' => 0,
            'tax_total' => 0,
            'total' => 0,
            'operation' => 'sale',
            'item_type' => 'product',
        ]);

        // 4. Define Complex Line Scenario
        // Line 1: 10 units * 100 EUR, 10% Discount, IVA 21% + RE 1.4%
        // Gross: 1000. Net Base: 900.
        // IVA (21% of 900) = 189.
        // RE (1.4% of 900) = 12.60.
        // Line Tax: 201.60. Line Total: 1101.60.

        // Line 2: 5 units * 200 EUR, 0% Discount, IVA 21% + IRPF 15% (Retención)
        // Gross: 1000. Net Base: 1000.
        // IVA (21% of 1000) = 210.
        // IRPF (15% of 1000) = -150. (Operation SUBTRACT)
        // Line Tax: 60. Line Total: 1060.

        $rawLines = [
            [
                'item_id' => $item->id,
                'name' => $item->name,
                'quantity' => 10,
                'unit_price' => 100.00,
                'discount_percent' => 10.0,
                'tax_rates' => [$iva21->id, $re14->id],
            ],
            [
                'item_id' => $item->id,
                'name' => 'Manual Service Line',
                'quantity' => 5,
                'unit_price' => 200.00,
                'discount_percent' => 0.0,
                'tax_rates' => [$iva21->id, $irpf15->id],
            ]
        ];

        // 5. Execute Processor
        $processor = new DocumentLineProcessor();
        $processor->processLines($document, $rawLines);

        // 6. Refresh and Assert
        $document->refresh();
        $lines = $document->lines()->with('taxes')->get();

        // Check Line 1
        $line1 = $lines[0];
        $this->assertEquals(900.00, (float) $line1->line_subtotal, 'Base Imponible de línea 1 incorrecta');
        $this->assertEquals(100.00, (float) $line1->discount_amount, 'Importe de descuento de línea 1 incorrecto');
        $this->assertEquals(201.60, (float) $line1->tax_amount, 'Importe de impuestos de línea 1 incorrecto');
        $this->assertEquals(1101.60, (float) $line1->line_total, 'Total de línea 1 incorrecto');

        // Check Line 2
        $line2 = $lines[1];
        $this->assertEquals(1000.00, (float) $line2->line_subtotal, 'Base Imponible de línea 2 incorrecta');
        $this->assertEquals(60.00, (float) $line2->tax_amount, 'Importe de impuestos (Neto con Retención) de línea 2 incorrecto');
        $this->assertEquals(1060.00, (float) $line2->line_total, 'Total de línea 2 incorrecto');

        // Check Document Totals
        // Subtotal: 900 + 1000 = 1900
        // Discount: 100 + 0 = 100
        // Tax Total: 201.60 + 60 = 261.60
        // Grand Total: 1101.60 + 1060 = 2161.60
        $this->assertEquals(1900.00, (float) $document->subtotal);
        $this->assertEquals(100.00, (float) $document->discount_total);
        $this->assertEquals(261.60, (float) $document->tax_total);
        $this->assertEquals(2161.60, (float) $document->total);

        // 7. Verify Inmutable Snapshots
        $this->assertNotNull($line1->item_snapshots);
        $this->assertEquals('TEST-SKU-001', $line1->item_snapshots['item_code']);
        $this->assertEquals('Original Item Name', $line1->item_snapshots['item_name']);
        
        // Change the original item name in DB
        $item->update(['name' => 'NEW MALICIOUS NAME']);
        
        // The snapshot MUST remain original
        $line1->refresh();
        $this->assertEquals('Original Item Name', $line1->item_snapshots['item_name'], 'Snapshot alterado tras cambio en el maestro de ítems');
    }
}
