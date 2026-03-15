<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\PaymentMethod;

use App\Domain\Entities\PaymentMethods\PaymentMethod;
use App\Domain\Interfaces\PaymentMethods\PaymentMethodRepositoryInterface;
use App\Infrastructure\Persistence\Mappers\PaymentMethod\PaymentMethodMapper;
use App\Models\Company as EloquentCompany;
use App\Models\PaymentMethod as EloquentPaymentMethod;

class EloquentPaymentMethodRepositoryCrud implements PaymentMethodRepositoryInterface
{
    public function index(): array
    {
        $methods = EloquentPaymentMethod::forActiveCompany()->paginate(15);

        return $methods->map(fn (EloquentPaymentMethod $method) => PaymentMethodMapper::toDomain($method))->toArray();
    }

    public function show(int $id): PaymentMethod
    {
        $method = EloquentPaymentMethod::findOrFail($id);

        return PaymentMethodMapper::toDomain($method);
    }

    public function create(PaymentMethod $paymentMethod): PaymentMethod
    {
        $activeCompany = EloquentCompany::forActiveCompany()->firstOrFail();
        $eloquentModel = $activeCompany->paymentMethods()->create(
            $paymentMethod->toPrimitives()
        );

        return PaymentMethodMapper::toDomain($eloquentModel);
    }

    public function update(PaymentMethod $paymentMethod): PaymentMethod
    {
        $eloquentModel = EloquentPaymentMethod::findOrFail($paymentMethod->getId());
        $eloquentModel->update($paymentMethod->toPrimitives());

        return PaymentMethodMapper::toDomain($eloquentModel);
    }

    public function findByIdOrFail(int $id): PaymentMethod
    {
        $eloquentModel = EloquentPaymentMethod::findOrFail($id);

        return PaymentMethodMapper::toDomain($eloquentModel);
    }

    public function getByCompanyId(int $companyId): array
    {
        $methods = EloquentPaymentMethod::where('company_id', $companyId)->get();

        return $methods->map(fn (EloquentPaymentMethod $method) => PaymentMethodMapper::toDomain($method))->toArray();
    }
}
