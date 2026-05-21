<?php

namespace App\Application\CashRegister\UseCases;

use App\Domain\Entities\CashRegister\DTOs\CloseSessionData;
use App\Domain\Exceptions\CashRegisterClosedException;
use App\Domain\Interfaces\CashRegister\CashRegisterRepositoryInterface;

class CloseCashRegisterUseCase
{
    public function __construct(
        private readonly CashRegisterRepositoryInterface $cashRegisterRepository
    ) {}

    public function execute(int $userId, int $companyId, CloseSessionData $data): void
    {
        // 1. Obtener la sesión activa del usuario
        $activeSession = $this->cashRegisterRepository->findActiveSessionByUser($userId, $companyId);
        if (! $activeSession) {
            throw new CashRegisterClosedException('No tiene ninguna sesión de caja activa abierta para cerrar.');
        }

        // 2. Validar que todos los movimientos estén verificados
        if ($this->cashRegisterRepository->hasUncheckedMovements($activeSession->id)) {
            throw new \App\Domain\Exceptions\UncheckedMovementsException;
        }

        // 3. Calculate closing balance from real movements to avoid client-side drift
        $closingBalanceReal = $this->cashRegisterRepository->calculateSessionBalance(
            sessionId: $activeSession->id,
            openingBalance: $activeSession->opening_balance
        );

        // 3. Cerrar la sesión en el repositorio
        $closedAt = now()->format('Y-m-d H:i:s');
        $this->cashRegisterRepository->closeSession(
            $activeSession->id,
            $userId,
            $closedAt,
            $closingBalanceReal,
            $data->notes
        );
    }
}
