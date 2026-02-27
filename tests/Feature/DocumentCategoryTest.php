<?php

namespace Tests\Feature;

use App\Models\DocumentCategory;
use App\Models\DocumentType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentCategoryTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_a_document_category_and_associate_types()
    {
        $category = DocumentCategory::create([
            'name' => 'Ventas Test',
            'code' => 'SALES_TEST',
            'module' => 'commercial',
            'settings' => ['stock_direction' => 'decrement']
        ]);

        $type = DocumentType::create([
            'name' => 'Factura Test',
            'code' => 'INV_TEST',
            'document_category_id' => $category->id,
            'is_active' => true,
        ]);

        $this->assertEquals('SALES_TEST', $type->category->code);
        $this->assertEquals('decrement', $type->category->settings['stock_direction']);
    }

    /** @test */
    public function seeders_create_expected_categories_and_types()
    {
        $this->seed(\Database\Seeders\DocumentCategorySeeder::class);
        $this->seed(\Database\Seeders\DocumentTypeSeeder::class);

        $salesCategory = DocumentCategory::where('code', 'SALES')->first();
        $this->assertNotNull($salesCategory);
        $this->assertEquals('commercial', $salesCategory->module);

        $invoiceType = DocumentType::where('code', 'INV')->first();
        $this->assertNotNull($invoiceType);
        $this->assertEquals($salesCategory->id, $invoiceType->document_category_id);
    }
}
