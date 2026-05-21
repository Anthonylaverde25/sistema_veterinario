<?php

namespace App\Domain\Interfaces\CashRegister;

use App\Domain\Entities\CashRegister\CashRegister;
use App\Domain\Entities\CashRegister\CashRegisterMovement;
use App\Domain\Entities\CashRegister\CashRegisterSession;

interface CashRegisterRepositoryInterface
{
    public function find(int $id): ?CashRegister;

    public function findSession(int $id): ?CashRegisterSession;

    public function findActiveSessionByUser(int $userId, int $companyId): ?CashRegisterSession;

    public function findLastClosedSessionOnRegister(int $registerId, int $companyId): ?CashRegisterSession;

    public function calculateSessionBalance(int $sessionId, float $openingBalance): float;

    public function openSession(CashRegisterSession $session): CashRegisterSession;

    public function closeSession(int $sessionId, int $closedById, string $closedAt, float $closingBalanceReal, ?string $notes): void;

    public function createMovement(CashRegisterMovement $movement): CashRegisterMovement;

    public function listRegistersByCompany(int $companyId): array;

    public function hasActiveSessionOnRegister(int $registerId): bool;

    public function hasUncheckedMovements(int $sessionId): bool;

    public function findMovement(int $id): ?CashRegisterMovement;

    public function updateMovement(CashRegisterMovement $movement): CashRegisterMovement;
}
