<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\PaymentMethod;

use App\Domain\Entities\PaymentMethods\PaymentMethod;
use App\Domain\Interfaces\PaymentMethods\PaymentMethodRepositoryActionInterface;
use App\Infrastructure\Persistence\Mappers\PaymentMethod\PaymentMethodMapper;
use App\Models\Company as EloquentCompany;
use App\Models\PaymentMethod as EloquentPaymentMethod;

class EloquentPaymentMethodRepositoryActions implements PaymentMethodRepositoryActionInterface
{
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
        $eloquentModel->update(PaymentMethodMapper::toEloquent($paymentMethod));

        return PaymentMethodMapper::toDomain($eloquentModel);
    }

    public function delete(int $id): bool
    {
        return EloquentPaymentMethod::destroy($id) > 0;
    }

    public function changeStatus(int $id, bool $status): bool
    {
        $eloquentModel = EloquentPaymentMethod::findOrFail($id);
        $eloquentModel->is_active = $status;

        return $eloquentModel->save();
    }
}
