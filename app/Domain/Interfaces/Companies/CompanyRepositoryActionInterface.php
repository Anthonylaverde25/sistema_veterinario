<?php
namespace App\Domain\Interfaces\Companies;

use App\Domain\Entities\Addresses\Address;

interface CompanyRepositoryActionInterface
{
    public function changeActiveCompany(int $companyId): void;
    public function addCompanyAddress(int $companyId, Address $data): Address;
}