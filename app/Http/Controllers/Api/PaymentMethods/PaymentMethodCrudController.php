<?php

namespace App\Http\Controllers\API\PaymentMethods;

use App\Http\Controllers\Controller;
use App\Application\PaymentMethods\Services\PaymentMethodService;
use App\Http\Resources\PaymentMethods\PaymentMethodCollection;
use App\Http\Resources\PaymentMethods\PaymentMethodCreatedResource;
use App\Http\Resources\PaymentMethods\PaymentMethodUpdatedResource;
use App\Http\Resources\PaymentMethods\PaymentMethodResource;
use App\Http\Requests\PaymentMethods\StorePaymentMethodRequest;
use App\Http\Requests\PaymentMethods\UpdatePaymentMethodRequest;
use App\Domain\Entities\PaymentMethods\DTOs\CreatePaymentMethodData;
use App\Domain\Entities\PaymentMethods\DTOs\UpdatePaymentMethodData;
use Illuminate\Support\Facades\Auth;

class PaymentMethodCrudController extends Controller
{
    public function __construct(
        private readonly PaymentMethodService $paymentMethodService
    ) {
    }

    public function index()
    {
        $paymentMethods = $this->paymentMethodService->index();
        return new PaymentMethodCollection($paymentMethods);
    }

    public function show(int $id)
    {
        $paymentMethod = $this->paymentMethodService->show($id);
        return new PaymentMethodResource($paymentMethod);
    }

    public function store(StorePaymentMethodRequest $request)
    {
        $data = CreatePaymentMethodData::fromArray($request->validated());
        $paymentMethod = $this->paymentMethodService->create($data);
        return (new PaymentMethodCreatedResource($paymentMethod))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdatePaymentMethodRequest $request, int $id)
    {
        $data = UpdatePaymentMethodData::fromArray($request->validated());
        $paymentMethod = $this->paymentMethodService->update($id, $data);
        return new PaymentMethodUpdatedResource($paymentMethod);
    }
}
