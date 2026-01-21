<?php

namespace App\Application\BankAccounts\UseCases\CRUD;

use App\Domain\Entities\BankAccounts\BankAccount;
use App\Domain\Entities\BankAccounts\DTOs\CreateBankAccountData;
use App\Domain\Interfaces\BankAccounts\BankAccountRepositoryInterface;

class CreateBankAccountUseCase
{
    public function __construct(
        private readonly BankAccountRepositoryInterface $repository
    ) {
    }

    public function execute(CreateBankAccountData $data): BankAccount
    {
        $bankAccount = BankAccount::create($data);
        $savedBankAccount = $this->repository->create($bankAccount);

        return $savedBankAccount;
    }
}
