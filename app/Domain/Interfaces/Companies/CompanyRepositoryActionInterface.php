<?php

namespace App\Domain\Interfaces\Companies;

use App\Domain\Entities\Addresses\Address;
use App\Domain\Entities\BankAccounts\BankAccount;
use App\Domain\Entities\Contacts\Contact;

interface CompanyRepositoryActionInterface
{
    public function changeActiveCompany(int $companyId): void;

    public function addCompanyAddress(int $companyId, Address $data): Address;

    public function addCompanyContact(int $companyId, Contact $data): Contact;

    public function changeDefaultAddress(int $addressId): void;

    public function addCompanyBankAccount(BankAccount $data): BankAccount;
}
