<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Company;

use App\Domain\Interfaces\Companies\CompanyRepositoryInterface;
use App\Domain\Entities\Companies\Company;
use App\Infrastructure\Persistence\Mappers\Company\CompanyMapper;
use App\Infrastructure\Persistence\Mappers\Address\AddressMapper;
use App\Infrastructure\Persistence\Mappers\Contact\ContactMapper;
use App\Models\Company as EloquentCompany;
use Illuminate\Pagination\LengthAwarePaginator;

class EloquentCompanyRepository implements CompanyRepositoryInterface
{
    public function index(int $perPage = 15): LengthAwarePaginator
    {
        return EloquentCompany::with(['addresses', 'contacts'])
            ->paginate($perPage)
            ->through(fn($company) => Company::fromPrimitives($company));
    }

    public function show(int $id): Company
    {
        $eloquentCompany = EloquentCompany::with(['addresses', 'contacts'])
            ->findOrFail($id);
        return CompanyMapper::toDomain($eloquentCompany);
    }

    public function create(Company $company): Company
    {
        // Create the company
        $eloquentCompany = EloquentCompany::create(CompanyMapper::toEloquent($company));

        // Create addresses if provided
        if (!empty($company->getAddresses())) {
            foreach ($company->getAddresses() as $address) {
                $eloquentCompany->addresses()->create(AddressMapper::toEloquent($address));
            }
        }

        // Create contacts if provided
        if (!empty($company->getContacts())) {
            foreach ($company->getContacts() as $contact) {
                $eloquentCompany->contacts()->create(ContactMapper::toEloquent($contact));
            }
        }

        // Reload with relationships
        $eloquentCompany->load(['addresses', 'contacts']);

        return $this->toEntity($eloquentCompany);

    }

    public function update(Company $company): Company
    {
        $eloquentCompany = EloquentCompany::findOrFail($company->getId());
        $eloquentCompany->update(CompanyMapper::toEloquent($company));

        // Reload with relationships
        $eloquentCompany->load(['addresses', 'contacts']);

        return CompanyMapper::toDomain($eloquentCompany);
    }

    public function findByIdOrFail(int $id): Company
    {
        $model = EloquentCompany::with(['addresses', 'contacts'])
            ->findOrFail($id);
        return $this->toEntity($model);
    }

    public function paginate(int $perPage = 15): array
    {
        $paginator = EloquentCompany::with(['addresses', 'contacts'])
            ->paginate($perPage);

        return [
            'data' => $paginator->items(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ];
    }

    public function delete(int $id): bool
    {
        return EloquentCompany::destroy($id) > 0;
    }

    public function toModel(Company $company): EloquentCompany
    {
        $attributes = $this->companyToArray($company);

        if ($company->getId()) {
            $model = EloquentCompany::find($company->getId());
            $model?->fill($attributes);
            return $model ?? new EloquentCompany($attributes);
        }

        return new EloquentCompany($attributes);
    }

    public function toEntity(EloquentCompany $model): Company
    {
        return Company::fromPrimitives($model);
    }

    private function companyToArray(Company $company): array
    {
        return [
            'name' => $company->getName(),
            'cif' => $company->getCif(),
        ];
    }
}
