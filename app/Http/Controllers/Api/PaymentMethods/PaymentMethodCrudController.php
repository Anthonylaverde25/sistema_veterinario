<?php

namespace App\Http\Controllers\API\PaymentMethods;

use App\Http\Controllers\Controller;
use App\Application\PaymentMethods\Services\PaymentMethodService;
use App\Http\Resources\PaymentMethods\PaymentMethodCollection;
use App\Http\Resources\PaymentMethods\PaymentMethodCreatedResource;
use App\Http\Requests\PaymentMethods\StorePaymentMethodRequest;
use App\Domain\Entities\PaymentMethods\DTOs\CreatePaymentMethodData;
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

    public function store(StorePaymentMethodRequest $request)
    {
        $data = CreatePaymentMethodData::fromArray($request->validated());
        $paymentMethod = $this->paymentMethodService->create($data);
        return (new PaymentMethodCreatedResource($paymentMethod))
            ->response()
            ->setStatusCode(201);
    }
}
