<?php

namespace App\Domain\Interfaces\Companies;

use App\Domain\Entities\Companies\Company;
use App\Models\Company as CompanyModel;
use Illuminate\Pagination\LengthAwarePaginator;

interface CompanyRepositoryInterface
{
    public function index(int $perPage = 15): LengthAwarePaginator;

    public function show(int $id): Company;

    public function create(Company $company): Company;

    public function findByIdOrFail(int $id): Company;

    public function paginate(int $perPage = 15): array;

    public function update(Company $company): Company;

    public function delete(int $id): bool;

    public function toModel(Company $company): CompanyModel;

    public function toEntity(CompanyModel $model): Company;
}
