<?php

namespace App\Infrastructure\Persistence\Eloquent\Mappers;

use App\Domain\Entities\Employee\Employee;
use App\Models\Employee as EloquentEmployee;
use Illuminate\Database\Eloquent\Collection;

class EmployeeMapper
{
    public static function toDomain(EloquentEmployee $employee): Employee
    {
        return Employee::fromPrimitives(
            id: $employee->id,
            company_id: $employee->company_id,
            department_id: $employee->department_id,
            job_position_id: $employee->job_position_id,
            first_name: $employee->first_name,
            last_name: $employee->last_name,
            document_type: $employee->document_type,
            document_number: $employee->document_number,
            birth_date: $employee->birth_date?->format('Y-m-d'),
            gender: $employee->gender,
            hire_date: $employee->hire_date->format('Y-m-d'),
            termination_date: $employee->termination_date?->format('Y-m-d'),
            status: $employee->status,
            addresses: $employee->relationLoaded('addresses') ? $employee->addresses : new Collection,
            contacts: $employee->relationLoaded('contacts') ? $employee->contacts : new Collection,
            bank_accounts: $employee->relationLoaded('bankAccounts') ? $employee->bankAccounts : new Collection,
            job_position: $employee->relationLoaded('jobPosition') && $employee->jobPosition ? $employee->jobPosition->toArray() : null,
            created_at: $employee->created_at?->format('Y-m-d H:i:s'),
            updated_at: $employee->updated_at?->format('Y-m-d H:i:s')
        );
    }

    public static function toEloquent(Employee $employee): EloquentEmployee
    {
        $eloquentEmployee = new EloquentEmployee;
        if ($employee->getId()) {
            $eloquentEmployee = EloquentEmployee::find($employee->getId()) ?? $eloquentEmployee;
        }

        $eloquentEmployee->company_id = $employee->getCompanyId();
        $eloquentEmployee->department_id = $employee->getDepartmentId();
        $eloquentEmployee->job_position_id = $employee->getJobPositionId();
        $eloquentEmployee->first_name = $employee->getFirstName();
        $eloquentEmployee->last_name = $employee->getLastName();
        $eloquentEmployee->document_type = $employee->getDocumentType();
        $eloquentEmployee->document_number = $employee->getDocumentNumber();
        $eloquentEmployee->birth_date = $employee->getBirthDate() ? \Illuminate\Support\Carbon::parse($employee->getBirthDate()) : null;
        $eloquentEmployee->gender = $employee->getGender();
        $eloquentEmployee->hire_date = \Illuminate\Support\Carbon::parse($employee->getHireDate());
        $eloquentEmployee->termination_date = $employee->getTerminationDate() ? \Illuminate\Support\Carbon::parse($employee->getTerminationDate()) : null;
        $eloquentEmployee->status = $employee->getStatus();

        return $eloquentEmployee;
    }
}
