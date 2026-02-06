<?php

namespace App\Http\Controllers\API\PaymentMethods;

use App\Domain\Entities\PaymentMethods\DTOs\CreatePaymentMethodData;
use App\Domain\Entities\PaymentMethods\DTOs\UpdatePaymentMethodData;
use App\Http\Controllers\Controller;
use App\Application\PaymentMethods\Services\PaymentMethodService;
use App\Http\Requests\PaymentMethods\StorePaymentMethodRequest;
use App\Http\Resources\PaymentMethods\PaymentMethodResource;
use App\Http\Resources\PaymentMethods\PaymentMethodCreatedResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentMethodActionsController extends Controller
{
    public function __construct(
        private readonly PaymentMethodService $paymentMethodService
    ) {
    }

    public function store(StorePaymentMethodRequest $request)
    {
        $data = CreatePaymentMethodData::fromArray($request->validatedWithCompany());
        $paymentMethod = $this->paymentMethodService->create($data);

        return (new PaymentMethodCreatedResource($paymentMethod))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'name' => 'nullable|string',
            'type' => 'nullable|string',
            'description' => 'nullable|string',
            'details' => 'nullable|array',
            'is_active' => 'nullable|boolean',
        ]);

        $dto = UpdatePaymentMethodData::fromArray($data);
        $paymentMethod = $this->paymentMethodService->update($id, $dto);

        return response()->json(['data' => new PaymentMethodResource($paymentMethod)]);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->paymentMethodService->delete($id);
        return response()->json(null, 204);
    }

    public function toggle(int $id): JsonResponse
    {
        $this->paymentMethodService->toggleStatus($id);

        return response()->json(new \App\Http\Resources\PaymentMethod\PaymentMethodActionResource(null));
    }
}
