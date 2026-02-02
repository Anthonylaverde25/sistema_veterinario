<?php
namespace App\Application\Companies\UseCases\actions;

use App\Domain\Entities\BankAccounts\BankAccount;
use App\Domain\Entities\BankAccounts\DTOs\CreateBankAccountData;
use App\Domain\Interfaces\Companies\CompanyRepositoryActionInterface;

final class AddCompanyBankAccountUseCase
{
    public function __construct(
        private readonly CompanyRepositoryActionInterface $companyRepositoryAction
    ) {
    }

    public function execute(CreateBankAccountData $data): BankAccount
    {
        $bankAccount = BankAccount::create($data);
        return $this->companyRepositoryAction->addCompanyBankAccount($bankAccount);
    }
}
