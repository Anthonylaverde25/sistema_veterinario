<?php

namespace App\Application\BankAccounts\UseCases\CRUD;
use App\Domain\Entities\BankAccounts\BankAccount;
use App\Domain\Interfaces\BankAccounts\BankAccountRepositoryInterface;

class ShowBankAccountUseCase
{
    public function __construct(
        private readonly BankAccountRepositoryInterface $repository
    ) {
    }

    public function execute(int $id): BankAccount
    {
        return $this->repository->show($id);
    }
}
