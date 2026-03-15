<?php

namespace Tests\Feature;

use App\Models\DocumentType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentTypeRefactorTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_a_document_type_with_module_and_settings()
    {
        $type = DocumentType::create([
            'name' => 'Factura Test',
            'code' => 'INV_TEST',
            'module' => 'SALES',
            'settings' => [
                'affects_stock' => true,
                'stock_direction' => 'decrement',
                'is_financial' => true,
            ],
            'is_active' => true,
        ]);

        $this->assertEquals('SALES', $type->module);
        $this->assertTrue($type->settings['affects_stock']);
        $this->assertEquals('decrement', $type->settings['stock_direction']);
    }

    /** @test */
    public function document_type_seeder_works_correctly()
    {
        $this->seed(\Database\Seeders\DocumentTypeSeeder::class);

        $invoice = DocumentType::where('code', 'INV')->first();
        $this->assertNotNull($invoice);
        $this->assertEquals('SALES', $invoice->module);
        $this->assertTrue($invoice->settings['is_financial']);

        $purchaseInvoice = DocumentType::where('code', 'PINV')->first();
        $this->assertNotNull($purchaseInvoice);
        $this->assertEquals('PURCHASES', $purchaseInvoice->module);
        $this->assertEquals('increment', $purchaseInvoice->settings['stock_direction']);
    }
}
