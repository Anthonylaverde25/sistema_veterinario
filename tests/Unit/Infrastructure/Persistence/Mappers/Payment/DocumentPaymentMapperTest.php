<?php

namespace Tests\Unit\Infrastructure\Persistence\Mappers\Payment;

use App\Domain\Entities\Payment\DocumentPayment;
use App\Infrastructure\Persistence\Mappers\Payment\DocumentPaymentMapper;
use App\Models\DocumentPayment as DocumentPaymentModel;
use Mockery;
use PHPUnit\Framework\TestCase;

class DocumentPaymentMapperTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
    }

    public function test_it_maps_eloquent_to_domain(): void
    {
        $id = 1;
        $document_id = 10;
        $company_id = 1;
        $amount = 100.50;
        $payment_date = '2024-03-12';
        $created_by = 5;
        $created_at = '2024-03-12 10:00:00';

        $model = Mockery::mock(DocumentPaymentModel::class);
        $model->shouldReceive('getAttribute')->with('id')->andReturn($id);
        $model->shouldReceive('getAttribute')->with('document_id')->andReturn($document_id);
        $model->shouldReceive('getAttribute')->with('company_id')->andReturn($company_id);
        $model->shouldReceive('getAttribute')->with('amount')->andReturn((string) $amount);
        $model->shouldReceive('getAttribute')->with('payment_date')->andReturn(new \DateTime($payment_date));
        $model->shouldReceive('getAttribute')->with('payment_method_id')->andReturn(null);
        $model->shouldReceive('getAttribute')->with('reference')->andReturn(null);
        $model->shouldReceive('getAttribute')->with('notes')->andReturn(null);
        $model->shouldReceive('getAttribute')->with('created_by')->andReturn($created_by);
        $model->shouldReceive('getAttribute')->with('created_at')->andReturn(new \DateTime($created_at));

        $entity = DocumentPaymentMapper::toDomain($model);

        $this->assertEquals($id, $entity->id);
        $this->assertEquals($document_id, $entity->document_id);
        $this->assertEquals($company_id, $entity->company_id);
        $this->assertEquals($amount, $entity->amount);
        $this->assertEquals($payment_date, $entity->payment_date);
        $this->assertEquals($created_by, $entity->created_by);
        $this->assertEquals($created_at, $entity->created_at);
    }

    public function test_it_maps_domain_to_persistence(): void
    {
        $entity = new DocumentPayment(
            id: 1,
            document_id: 10,
            company_id: 1,
            amount: 100.50,
            payment_date: '2024-03-12',
            payment_method_id: 1,
            reference: 'REF-001',
            notes: 'Test',
            created_by: 5
        );

        $persistence = DocumentPaymentMapper::toPersistence($entity);

        $this->assertEquals(1, $persistence['id']);
        $this->assertEquals(10, $persistence['document_id']);
        $this->assertEquals(1, $persistence['company_id']);
        $this->assertEquals(100.50, $persistence['amount']);
        $this->assertEquals('2024-03-12', $persistence['payment_date']);
        $this->assertEquals(1, $persistence['payment_method_id']);
        $this->assertEquals('REF-001', $persistence['reference']);
        $this->assertEquals('Test', $persistence['notes']);
        $this->assertEquals(5, $persistence['created_by']);
        $this->assertArrayNotHasKey('created_at', $persistence);
    }
}
