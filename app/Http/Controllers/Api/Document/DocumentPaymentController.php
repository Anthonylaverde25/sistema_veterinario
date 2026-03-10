<?php

namespace App\Http\Controllers\API\Document;

use App\Http\Controllers\Controller;
use App\Application\Document\UseCases\RecordPaymentUseCase;
use App\Http\Requests\Document\RecordPaymentRequest;
use App\Domain\Entities\Document\DTOs\RecordPaymentData;
use Illuminate\Http\JsonResponse;

class DocumentPaymentController extends Controller
{
    public function __construct(
        private readonly RecordPaymentUseCase $recordPaymentUseCase
    ) {
    }

    public function store(RecordPaymentRequest $request, int $id): JsonResponse
    {
        $data = new RecordPaymentData(
            amount: (float) $request->amount,
            payment_date: $request->payment_date,
            payment_method_id: $request->payment_method_id,
            reference: $request->reference,
            notes: $request->notes
        );

        $payment = $this->recordPaymentUseCase->execute($id, $data);

        return response()->json([
            'message' => 'Payment recorded successfully.',
            'data' => [
                'id' => $payment->id,
                'amount' => $payment->amount,
                'payment_date' => $payment->payment_date,
                'reference' => $payment->reference,
            ]
        ], 201);
    }
}
