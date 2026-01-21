<?php

namespace App\Application\BankAccounts\UseCases\CRUD;

use App\Domain\Entities\BankAccounts\DTOs\UpdateBankAccountData;
use App\Domain\Entities\BankAccounts\BankAccount;
use App\Domain\Interfaces\BankAccounts\BankAccountRepositoryInterface;

class UpdateBankAccountUseCase
{
    public function __construct(
        private readonly BankAccountRepositoryInterface $repository
    ) {
    }

    public function execute(int $id, UpdateBankAccountData $data): BankAccount
    {
        $updatedBankAccount = BankAccount::update($id, $data);
        return $this->repository->update($updatedBankAccount);
    }
}
