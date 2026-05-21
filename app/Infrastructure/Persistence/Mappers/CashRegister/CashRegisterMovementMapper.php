<?php

namespace App\Infrastructure\Persistence\Mappers\CashRegister;

use App\Domain\Entities\CashRegister\CashRegisterMovement as CashRegisterMovementEntity;
use App\Models\CashRegisterMovement as CashRegisterMovementModel;

class CashRegisterMovementMapper
{
    public static function toDomain(CashRegisterMovementModel $model): CashRegisterMovementEntity
    {
        return CashRegisterMovementEntity::fromPrimitives([
            'id' => $model->id,
            'cash_register_session_id' => $model->cash_register_session_id,
            'amount' => (float) $model->amount,
            'direction' => $model->direction,
            'type' => $model->type,
            'payment_id' => $model->payment_id,
            'payment_method_id' => $model->payment_method_id,
            'notes' => $model->notes,
            'created_by' => $model->created_by,
            'checked' => (bool) $model->checked,
        ]);
    }

    public static function toPersistence(CashRegisterMovementEntity $entity): array
    {
        return array_filter($entity->toPrimitives(), fn ($value) => ! is_null($value));
    }
}
