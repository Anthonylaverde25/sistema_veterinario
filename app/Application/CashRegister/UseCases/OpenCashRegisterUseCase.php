<?php

namespace App\Application\CashRegister\UseCases;

use App\Domain\Entities\CashRegister\CashRegisterSession;
use App\Domain\Entities\CashRegister\DTOs\OpenSessionData;
use App\Domain\Exceptions\CashRegisterAlreadyOpenException;
use App\Domain\Interfaces\CashRegister\CashRegisterRepositoryInterface;

class OpenCashRegisterUseCase
{
    public function __construct(
        private readonly CashRegisterRepositoryInterface $cashRegisterRepository
    ) {}

    public function execute(int $userId, int $companyId, OpenSessionData $data): CashRegisterSession
    {
        // 1. Validar que el usuario no tenga ya una sesión de caja activa
        $activeSession = $this->cashRegisterRepository->findActiveSessionByUser($userId, $companyId);
        if ($activeSession) {
            throw new CashRegisterAlreadyOpenException;
        }

        // 2. Validar que la caja seleccionada no esté abierta por otro usuario
        if ($this->cashRegisterRepository->hasActiveSessionOnRegister($data->cash_register_id)) {
            throw new CashRegisterAlreadyOpenException('Esta caja registradora ya tiene un turno activo abierto por otro usuario.');
        }

        // 3. Resolve opening balance: last closed session closing balance or 0 when no history exists
        $lastClosedSession = $this->cashRegisterRepository
            ->findLastClosedSessionOnRegister($data->cash_register_id, $companyId);
        $openingBalance = 0.0;
        if ($lastClosedSession && $lastClosedSession->closing_balance_real !== null) {
            $openingBalance = $lastClosedSession->closing_balance_real;
        }

        // 4. Create cash session
        $session = new CashRegisterSession(
            id: null,
            cash_register_id: $data->cash_register_id,
            opened_by_id: $userId,
            closed_by_id: null,
            opened_at: now()->format('Y-m-d H:i:s'),
            closed_at: null,
            opening_balance: $openingBalance,
            closing_balance_real: null,
            status: 'open',
            notes: $data->notes
        );

        return $this->cashRegisterRepository->openSession($session);
    }
}
