<?php

namespace App\Http\Controllers\API\Document;

use App\Application\Document\UseCases\RecordPaymentUseCase;
use App\Domain\Entities\Payment\DTOs\CreatePaymentData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Document\RecordPaymentRequest;
use App\Models\DocumentPayment;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;

class DocumentPaymentController extends Controller
{
    public function __construct(
        private readonly RecordPaymentUseCase $recordPaymentUseCase
    ) {}

    public function index(int $id): JsonResponse
    {
        $payments = DocumentPayment::where('document_id', $id)
            ->with(['paymentMethod', 'createdBy'])
            ->orderBy('payment_date', 'desc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($payment) {
                return [
                    'id' => $payment->id,
                    'amount' => (float) $payment->amount,
                    'payment_date' => $payment->payment_date->format('Y-m-d'),
                    'reference' => $payment->reference,
                    'notes' => $payment->notes,
                    'payment_method_id' => $payment->payment_method_id,
                    'payment_method_name' => $payment->paymentMethod ? $payment->paymentMethod->name : null,
                    'created_by' => $payment->createdBy ? $payment->createdBy->name : null,
                    'created_at' => $payment->created_at->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'status' => 'success',
            'data' => $payments,
        ]);
    }

    public function store(RecordPaymentRequest $request, int $id): JsonResponse
    {
        try {
            $data = new CreatePaymentData(
                amount: (float) $request->amount,
                payment_date: $request->payment_date,
                payment_method_id: $request->payment_method_id,
                reference: $request->reference,
                notes: $request->notes,
                allocations: $request->allocations
            );

            $payment = $this->recordPaymentUseCase->execute($id, $data);

            return response()->json([
                'message' => 'Payment recorded successfully.',
                'data' => [
                    'id' => $payment->id,
                    'amount' => $payment->amount,
                    'payment_date' => $payment->payment_date,
                    'reference' => $payment->reference,
                ],
            ], 201);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
