<?php

namespace App\Application\BankAccounts\UseCases\CRUD;

use App\Domain\Interfaces\BankAccounts\BankAccountRepositoryInterface;

class DeleteBankAccountUseCase
{
    public function __construct(
        private readonly BankAccountRepositoryInterface $repository
    ) {
    }

    public function execute(int $id): bool
    {
        // First check if bank account exists
        $this->repository->findByIdOrFail($id);

        return $this->repository->delete($id);
    }
}
