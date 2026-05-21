<?php

namespace App\Infrastructure\Persistence\Mappers\CashRegister;

use App\Domain\Entities\CashRegister\CashRegisterSession as CashRegisterSessionEntity;
use App\Models\CashRegisterSession as CashRegisterSessionModel;

class CashRegisterSessionMapper
{
    public static function toDomain(CashRegisterSessionModel $model): CashRegisterSessionEntity
    {
        $openedAt = $model->opened_at;
        $formattedOpenedAt = $openedAt instanceof \DateTimeInterface ? $openedAt->format('Y-m-d H:i:s') : (string) $openedAt;

        $closedAt = $model->closed_at;
        $formattedClosedAt = $closedAt instanceof \DateTimeInterface ? $closedAt->format('Y-m-d H:i:s') : ($closedAt ? (string) $closedAt : null);

        return CashRegisterSessionEntity::fromPrimitives([
            'id' => $model->id,
            'cash_register_id' => $model->cash_register_id,
            'opened_by_id' => $model->opened_by_id,
            'closed_by_id' => $model->closed_by_id,
            'opened_at' => $formattedOpenedAt,
            'closed_at' => $formattedClosedAt,
            'opening_balance' => (float) $model->opening_balance,
            'closing_balance_real' => ! is_null($model->closing_balance_real) ? (float) $model->closing_balance_real : null,
            'status' => $model->status,
            'notes' => $model->notes,
        ]);
    }

    public static function toPersistence(CashRegisterSessionEntity $entity): array
    {
        return array_filter($entity->toPrimitives(), fn ($value) => ! is_null($value));
    }
}
