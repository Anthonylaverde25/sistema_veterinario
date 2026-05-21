<?php

namespace App\Infrastructure\Persistence\Mappers\CashRegister;

use App\Domain\Entities\CashRegister\CashRegister as CashRegisterEntity;
use App\Models\CashRegister as CashRegisterModel;

class CashRegisterMapper
{
    public static function toDomain(CashRegisterModel $model): CashRegisterEntity
    {
        return CashRegisterEntity::fromPrimitives([
            'id' => $model->id,
            'company_id' => $model->company_id,
            'name' => $model->name,
            'status' => $model->status,
        ]);
    }

    public static function toPersistence(CashRegisterEntity $entity): array
    {
        return array_filter($entity->toPrimitives(), fn ($value) => ! is_null($value));
    }
}
