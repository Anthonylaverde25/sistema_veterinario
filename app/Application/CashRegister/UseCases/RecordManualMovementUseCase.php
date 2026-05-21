<?php

namespace App\Application\CashRegister\UseCases;

use App\Domain\Entities\CashRegister\CashRegisterMovement;
use App\Domain\Entities\CashRegister\DTOs\CreateMovementData;
use App\Domain\Exceptions\CashRegisterClosedException;
use App\Domain\Interfaces\CashRegister\CashRegisterRepositoryInterface;

class RecordManualMovementUseCase
{
    public function __construct(
        private readonly CashRegisterRepositoryInterface $cashRegisterRepository
    ) {}

    public function execute(int $userId, int $companyId, CreateMovementData $data): CashRegisterMovement
    {
        // 1. Obtener sesión activa del usuario
        $activeSession = $this->cashRegisterRepository->findActiveSessionByUser($userId, $companyId);
        if (! $activeSession) {
            throw new CashRegisterClosedException('Debe tener una sesión de caja activa abierta para registrar movimientos.');
        }

        // 2. Crear entidad de movimiento
        $movement = new CashRegisterMovement(
            id: null,
            cash_register_session_id: $activeSession->id,
            amount: $data->amount,
            direction: $data->direction,
            type: $data->type,
            payment_id: null,
            payment_method_id: $data->payment_method_id,
            notes: $data->notes,
            created_by: $userId
        );

        return $this->cashRegisterRepository->createMovement($movement);
    }
}
