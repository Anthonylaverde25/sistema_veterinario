<?php

namespace App\Application\CashRegister\UseCases;

use App\Domain\Entities\CashRegister\CashRegisterMovement;
use App\Domain\Interfaces\CashRegister\CashRegisterRepositoryInterface;

class ToggleMovementCheckedUseCase
{
    public function __construct(
        private readonly CashRegisterRepositoryInterface $cashRegisterRepository
    ) {}

    public function execute(int $movementId): CashRegisterMovement
    {
        $movement = $this->cashRegisterRepository->findMovement($movementId);
        if (! $movement) {
            throw new \InvalidArgumentException('Movimiento no encontrado.');
        }

        $updatedMovement = new CashRegisterMovement(
            id: $movement->id,
            cash_register_session_id: $movement->cash_register_session_id,
            amount: $movement->amount,
            direction: $movement->direction,
            type: $movement->type,
            payment_id: $movement->payment_id,
            payment_method_id: $movement->payment_method_id,
            notes: $movement->notes,
            created_by: $movement->created_by,
            checked: ! $movement->checked
        );

        return $this->cashRegisterRepository->updateMovement($updatedMovement);
    }
}
