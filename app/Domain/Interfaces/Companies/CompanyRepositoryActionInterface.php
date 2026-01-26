<?php
namespace App\Domain\Interfaces\Companies;

interface CompanyRepositoryActionInterface
{
    public function changeActiveCompany(int $companyId): void;
}