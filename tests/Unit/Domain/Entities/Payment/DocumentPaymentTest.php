<?php

namespace Tests\Unit\Domain\Entities\Payment;

use App\Domain\Entities\Payment\DocumentPayment;
use App\Domain\Entities\Payment\DTOs\CreatePaymentData;
use PHPUnit\Framework\TestCase;

class DocumentPaymentTest extends TestCase
{
    public function test_it_can_be_created_from_dto(): void
    {
        $dto = new CreatePaymentData(
            amount: 100.50,
            payment_date: '2024-03-12',
            payment_method_id: 1,
            reference: 'REF-001',
            notes: 'Test payment'
        );

        $payment = DocumentPayment::create(
            document_id: 10,
            company_id: 1,
            created_by: 5,
            data: $dto
        );

        $this->assertEquals(10, $payment->document_id);
        $this->assertEquals(1, $payment->company_id);
        $this->assertEquals(100.50, $payment->amount);
        $this->assertEquals('2024-03-12', $payment->payment_date);
        $this->assertEquals(1, $payment->payment_method_id);
        $this->assertEquals('REF-001', $payment->reference);
        $this->assertEquals('Test payment', $payment->notes);
        $this->assertEquals(5, $payment->created_by);
        $this->assertNull($payment->id);
    }

    public function test_it_can_be_created_from_primitives(): void
    {
        $data = [
            'id' => 1,
            'document_id' => 10,
            'company_id' => 1,
            'amount' => 100.50,
            'payment_date' => '2024-03-12',
            'payment_method_id' => 1,
            'reference' => 'REF-001',
            'notes' => 'Test payment',
            'created_by' => 5,
            'created_at' => '2024-03-12 10:00:00',
        ];

        $payment = DocumentPayment::fromPrimitives($data);

        $this->assertEquals(1, $payment->id);
        $this->assertEquals(10, $payment->document_id);
        $this->assertEquals(1, $payment->company_id);
        $this->assertEquals(100.50, $payment->amount);
        $this->assertEquals('2024-03-12', $payment->payment_date);
        $this->assertEquals(1, $payment->payment_method_id);
        $this->assertEquals('REF-001', $payment->reference);
        $this->assertEquals('Test payment', $payment->notes);
        $this->assertEquals(5, $payment->created_by);
        $this->assertEquals('2024-03-12 10:00:00', $payment->created_at);
    }

    public function test_it_can_be_converted_to_primitives(): void
    {
        $payment = new DocumentPayment(
            id: 1,
            document_id: 10,
            company_id: 1,
            amount: 100.50,
            payment_date: '2024-03-12',
            payment_method_id: 1,
            reference: 'REF-001',
            notes: 'Test payment',
            created_by: 5,
            created_at: '2024-03-12 10:00:00'
        );

        $primitives = $payment->toPrimitives();

        $this->assertEquals(1, $primitives['id']);
        $this->assertEquals(10, $primitives['document_id']);
        $this->assertEquals(1, $primitives['company_id']);
        $this->assertEquals(100.50, $primitives['amount']);
        $this->assertEquals('2024-03-12', $primitives['payment_date']);
        $this->assertEquals(1, $primitives['payment_method_id']);
        $this->assertEquals('REF-001', $primitives['reference']);
        $this->assertEquals('Test payment', $primitives['notes']);
        $this->assertEquals(5, $primitives['created_by']);
        $this->assertEquals('2024-03-12 10:00:00', $primitives['created_at']);
    }
}
