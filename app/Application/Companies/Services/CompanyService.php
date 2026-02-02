<?php
declare(strict_types=1);
namespace App\Application\Companies\Services;

use App\Application\Companies\UseCases\actions\ChangeActiveCompanyUseCase;
use App\Application\Companies\UseCases\actions\AddCompanyAddressUseCase;
use App\Application\Companies\UseCases\actions\AddCompanyContactUseCase;
use App\Application\Companies\UseCases\actions\ChangeDefaultAddressUseCase;
use App\Application\Companies\UseCases\actions\ChangeDefaultContactUseCase;
use App\Application\Companies\UseCases\actions\AddCompanyBankAccountUseCase;
use App\Application\Companies\UseCases\CRUD\CreateCompanyUseCase;
use App\Application\Companies\UseCases\CRUD\DeleteCompanyUseCase;
use App\Application\Companies\UseCases\CRUD\ListCompaniesUseCase;
use App\Application\Companies\UseCases\CRUD\ShowCompanyUseCase;
use App\Application\Companies\UseCases\CRUD\UpdateCompanyUseCase;
use App\Domain\Entities\Companies\DTOs\CreateCompanyData;
use App\Domain\Entities\Companies\DTOs\UpdateCompanyData;
use App\Domain\Entities\Addresses\Address;
use App\Domain\Entities\Addresses\DTOs\CreateAddressData;
use App\Domain\Entities\Contacts\Contact;
use App\Domain\Entities\Contacts\DTOs\CreateContactData;
use App\Domain\Entities\BankAccounts\BankAccount;
use App\Domain\Entities\BankAccounts\DTOs\CreateBankAccountData;

final class CompanyService
{
    public function __construct(
        private readonly CreateCompanyUseCase $createCompanyUseCase,
        private readonly ShowCompanyUseCase $showCompanyUseCase,
        private readonly UpdateCompanyUseCase $updateCompanyUseCase,
        private readonly DeleteCompanyUseCase $deleteCompanyUseCase,
        private readonly ListCompaniesUseCase $listCompaniesUseCase,
        private readonly ChangeActiveCompanyUseCase $changeActiveCompanyUseCase,
        private readonly AddCompanyAddressUseCase $addCompanyAddressUseCase,
        private readonly AddCompanyContactUseCase $addCompanyContactUseCase,
        private readonly ChangeDefaultAddressUseCase $changeDefaultAddressUseCase,
        private readonly ChangeDefaultContactUseCase $changeDefaultContactUseCase,
        private readonly AddCompanyBankAccountUseCase $addCompanyBankAccountUseCase,
    ) {
    }

    public function index(int $perPage = 15)
    {
        return $this->listCompaniesUseCase->execute($perPage);
    }

    public function create(CreateCompanyData $data)
    {
        return $this->createCompanyUseCase->execute($data);
    }

    public function show(int $id)
    {
        return $this->showCompanyUseCase->execute($id);
    }

    public function update(int $id, UpdateCompanyData $data)
    {
        return $this->updateCompanyUseCase->execute($id, $data);
    }

    public function delete(int $id)
    {
        return $this->deleteCompanyUseCase->execute($id);
    }

    public function changeActiveCompany(int $companyId)
    {
        return $this->changeActiveCompanyUseCase->execute($companyId);
    }

    public function addCompanyAddress(int $companyId, CreateAddressData $data): Address
    {
        return $this->addCompanyAddressUseCase->execute($companyId, $data);
    }

    public function addCompanyContact(int $companyId, CreateContactData $data): Contact
    {
        return $this->addCompanyContactUseCase->execute($companyId, $data);
    }

    public function changeDefaultAddress(int $addressId): void
    {
        $this->changeDefaultAddressUseCase->execute($addressId);
    }

    public function changeDefaultContact(int $contactId): void
    {
        $this->changeDefaultContactUseCase->execute($contactId);
    }

    public function addCompanyBankAccount(CreateBankAccountData $data): BankAccount
    {
        return $this->addCompanyBankAccountUseCase->execute($data);
    }
}
