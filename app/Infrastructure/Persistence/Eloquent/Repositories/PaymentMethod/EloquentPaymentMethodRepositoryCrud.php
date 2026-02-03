<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\PaymentMethod;

use App\Domain\Interfaces\PaymentMethods\PaymentMethodRepositoryInterface;
use App\Domain\Entities\PaymentMethods\PaymentMethod;
use App\Infrastructure\Persistence\Mappers\PaymentMethod\PaymentMethodMapper;
use App\Models\PaymentMethod as EloquentPaymentMethod;
use App\Models\Company as EloquentCompany;

class EloquentPaymentMethodRepositoryCrud implements PaymentMethodRepositoryInterface
{
    public function index(): array
    {
        $methods = EloquentPaymentMethod::forActiveCompany()->paginate(15);
        return $methods->map(fn(EloquentPaymentMethod $method) => PaymentMethodMapper::toDomain($method))->toArray();
    }

    public function show(int $id): PaymentMethod
    {
        $method = EloquentPaymentMethod::findOrFail($id);
        return PaymentMethodMapper::toDomain($method);
    }

    public function create(PaymentMethod $paymentMethod): PaymentMethod
    {
        // Obtener la empresa activa usando el scope
        $activeCompany = EloquentCompany::forActiveCompany()->firstOrFail();

        // Crear el método de pago usando la relación hasMany
        $eloquentModel = $activeCompany->paymentMethods()->create([
            'name' => $paymentMethod->getName(),
            'type' => $paymentMethod->getType(),
            'description' => $paymentMethod->getDescription(),
            'details' => $paymentMethod->getDetails(),
            'is_active' => $paymentMethod->getIsActive(),
        ]);

        return PaymentMethodMapper::toDomain($eloquentModel);
    }

    public function update(PaymentMethod $paymentMethod): PaymentMethod
    {
        $eloquentModel = EloquentPaymentMethod::findOrFail($paymentMethod->getId());
        $eloquentModel->update([
            'name' => $paymentMethod->getName(),
            'type' => $paymentMethod->getType(),
            'description' => $paymentMethod->getDescription(),
            'details' => $paymentMethod->getDetails(),
            'is_active' => $paymentMethod->getIsActive(),
        ]);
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
        return $methods->map(fn(EloquentPaymentMethod $method) => PaymentMethodMapper::toDomain($method))->toArray();
    }
}
