<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Employee;

use App\Domain\Entities\Employee\Employee;
use App\Domain\Interfaces\Employee\EmployeeRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Mappers\EmployeeMapper;
use App\Infrastructure\Persistence\Eloquent\Traits\SyncsEloquentRelations;
use App\Models\Employee as EloquentEmployee;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class EloquentEmployeeRepository implements EmployeeRepositoryInterface
{
    use SyncsEloquentRelations;

    private const RELATIONS = [
        'addresses',
        'contacts',
        'bankAccounts',
        'department',
        'jobPosition',
        'user',
    ];

    public function index(?string $search = null): Collection
    {
        $query = EloquentEmployee::forActiveCompany();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('document_number', 'like', "%{$search}%");
            });
        }

        $employees = $query->with(self::RELATIONS)->get();

        return $employees->map(fn (EloquentEmployee $employee) => EmployeeMapper::toDomain($employee));
    }

    public function show(int $id): ?Employee
    {
        $employee = EloquentEmployee::with(self::RELATIONS)->find($id);

        if (! $employee) {
            return null;
        }

        return EmployeeMapper::toDomain($employee);
    }

    public function create(Employee $entity): Employee
    {
        return DB::transaction(function () use ($entity) {
            $employee = EloquentEmployee::create($entity->toPrimitives());

            $this->createRelated($employee, 'addresses', $entity->getRawAddresses());
            $this->createRelated($employee, 'contacts', $entity->getRawContacts());
            $this->createRelated($employee, 'bankAccounts', $entity->getRawBankAccounts());

            return EmployeeMapper::toDomain($employee->fresh(self::RELATIONS));
        });
    }

    public function update(Employee $entity): Employee
    {
        return DB::transaction(function () use ($entity) {
            $employee = EloquentEmployee::findOrFail($entity->getId());
            $employee->update(array_filter($entity->toPrimitives(), fn ($value) => ! is_null($value)));

            if (! is_null($entity->getRawAddresses())) {
                $this->syncOneToMany($employee, 'addresses', $entity->getRawAddresses());
            }

            if (! is_null($entity->getRawContacts())) {
                $this->syncOneToMany($employee, 'contacts', $entity->getRawContacts());
            }

            if (! is_null($entity->getRawBankAccounts())) {
                $this->syncOneToMany($employee, 'bankAccounts', $entity->getRawBankAccounts());
            }

            return EmployeeMapper::toDomain($employee->fresh(self::RELATIONS));
        });
    }

    public function delete(int $id): bool
    {
        return EloquentEmployee::destroy($id) > 0;
    }
}
