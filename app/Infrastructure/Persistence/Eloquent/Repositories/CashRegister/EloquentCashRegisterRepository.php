<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\CashRegister;

use App\Domain\Entities\CashRegister\CashRegister as CashRegisterEntity;
use App\Domain\Entities\CashRegister\CashRegisterMovement as CashRegisterMovementEntity;
use App\Domain\Entities\CashRegister\CashRegisterSession as CashRegisterSessionEntity;
use App\Domain\Interfaces\CashRegister\CashRegisterRepositoryInterface;
use App\Infrastructure\Persistence\Mappers\CashRegister\CashRegisterMapper;
use App\Infrastructure\Persistence\Mappers\CashRegister\CashRegisterMovementMapper;
use App\Infrastructure\Persistence\Mappers\CashRegister\CashRegisterSessionMapper;
use App\Models\CashRegister as CashRegisterModel;
use App\Models\CashRegisterMovement as CashRegisterMovementModel;
use App\Models\CashRegisterSession as CashRegisterSessionModel;

class EloquentCashRegisterRepository implements CashRegisterRepositoryInterface
{
    public function find(int $id): ?CashRegisterEntity
    {
        $model = CashRegisterModel::find($id);

        return $model ? CashRegisterMapper::toDomain($model) : null;
    }

    public function findSession(int $id): ?CashRegisterSessionEntity
    {
        $model = CashRegisterSessionModel::find($id);

        return $model ? CashRegisterSessionMapper::toDomain($model) : null;
    }

    public function findActiveSessionByUser(int $userId, int $companyId): ?CashRegisterSessionEntity
    {
        $model = CashRegisterSessionModel::where('opened_by_id', $userId)
            ->where('status', 'open')
            ->whereHas('cashRegister', fn ($q) => $q->where('company_id', $companyId))
            ->first();

        return $model ? CashRegisterSessionMapper::toDomain($model) : null;
    }

    public function findLastClosedSessionOnRegister(int $registerId, int $companyId): ?CashRegisterSessionEntity
    {
        $model = CashRegisterSessionModel::where('cash_register_id', $registerId)
            ->where('status', 'closed')
            ->whereHas('cashRegister', fn ($q) => $q->where('company_id', $companyId))
            ->orderByDesc('closed_at')
            ->first();

        return $model ? CashRegisterSessionMapper::toDomain($model) : null;
    }

    public function openSession(CashRegisterSessionEntity $session): CashRegisterSessionEntity
    {
        $model = CashRegisterSessionModel::create(CashRegisterSessionMapper::toPersistence($session));

        return CashRegisterSessionMapper::toDomain($model);
    }

    public function calculateSessionBalance(int $sessionId, float $openingBalance): float
    {
        $inflows = (float) CashRegisterMovementModel::where('cash_register_session_id', $sessionId)
            ->where('direction', 'in')
            ->sum('amount');

        $outflows = (float) CashRegisterMovementModel::where('cash_register_session_id', $sessionId)
            ->where('direction', 'out')
            ->sum('amount');

        return $openingBalance + $inflows - $outflows;
    }

    public function closeSession(int $sessionId, int $closedById, string $closedAt, float $closingBalanceReal, ?string $notes): void
    {
        CashRegisterSessionModel::where('id', $sessionId)->update([
            'closed_by_id' => $closedById,
            'closed_at' => $closedAt,
            'closing_balance_real' => $closingBalanceReal,
            'status' => 'closed',
            'notes' => $notes,
        ]);
    }

    public function createMovement(CashRegisterMovementEntity $movement): CashRegisterMovementEntity
    {
        $model = CashRegisterMovementModel::create(CashRegisterMovementMapper::toPersistence($movement));

        return CashRegisterMovementMapper::toDomain($model);
    }

    public function listRegistersByCompany(int $companyId): array
    {
        return CashRegisterModel::where('company_id', $companyId)
            ->get()
            ->map(fn ($model) => CashRegisterMapper::toDomain($model))
            ->toArray();
    }

    public function hasActiveSessionOnRegister(int $registerId): bool
    {
        return CashRegisterSessionModel::where('cash_register_id', $registerId)
            ->where('status', 'open')
            ->exists();
    }

    public function hasUncheckedMovements(int $sessionId): bool
    {
        return CashRegisterMovementModel::where('cash_register_session_id', $sessionId)
            ->where('checked', false)
            ->exists();
    }

    public function findMovement(int $id): ?CashRegisterMovementEntity
    {
        $model = CashRegisterMovementModel::find($id);

        return $model ? CashRegisterMovementMapper::toDomain($model) : null;
    }

    public function updateMovement(CashRegisterMovementEntity $movement): CashRegisterMovementEntity
    {
        $model = CashRegisterMovementModel::findOrFail($movement->id);
        $model->update(CashRegisterMovementMapper::toPersistence($movement));

        return CashRegisterMovementMapper::toDomain($model);
    }
}
