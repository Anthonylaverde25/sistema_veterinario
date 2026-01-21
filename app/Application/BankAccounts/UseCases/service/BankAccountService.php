<?php
declare(strict_types=1);
namespace App\Application\BankAccounts\UseCases\service;

use App\Application\BankAccounts\UseCases\CRUD\CreateBankAccountUseCase;
use App\Application\BankAccounts\UseCases\CRUD\DeleteBankAccountUseCase;
use App\Application\BankAccounts\UseCases\CRUD\ListBankAccountsUseCase;
use App\Application\BankAccounts\UseCases\CRUD\ShowBankAccountUseCase;
use App\Application\BankAccounts\UseCases\CRUD\UpdateBankAccountUseCase;
use App\Domain\Entities\BankAccounts\DTOs\CreateBankAccountData;
use App\Domain\Entities\BankAccounts\DTOs\UpdateBankAccountData;

final class BankAccountService
{
    public function __construct(
        private readonly CreateBankAccountUseCase $createBankAccountUseCase,
        private readonly ShowBankAccountUseCase $showBankAccountUseCase,
        private readonly UpdateBankAccountUseCase $updateBankAccountUseCase,
        private readonly DeleteBankAccountUseCase $deleteBankAccountUseCase,
        private readonly ListBankAccountsUseCase $listBankAccountsUseCase,

    ) {
    }


    public function index(int $perPage = 15)
    {
        return $this->listBankAccountsUseCase->execute($perPage);
    }

    public function create(CreateBankAccountData $data)
    {
        return $this->createBankAccountUseCase->execute($data);
    }

    public function show(int $id)
    {
        return $this->showBankAccountUseCase->execute($id);
    }

    public function update(int $id, UpdateBankAccountData $data)
    {
        return $this->updateBankAccountUseCase->execute($id, $data);
    }

    public function delete(int $id)
    {
        return $this->deleteBankAccountUseCase->execute($id);
    }
}
