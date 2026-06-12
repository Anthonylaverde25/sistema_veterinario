<?php

namespace App\Http\Resources\Employee;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class EmployeeCollection extends ResourceCollection
{
    public static $wrap = 'employees';

    public function toArray(Request $request): array
    {
        return $this->collection->map(function ($employee) {
            return [
                'id' => $employee->getId(),
                'company_id' => $employee->getCompanyId(),
                'department_id' => $employee->getDepartmentId(),
                'first_name' => $employee->getFirstName(),
                'last_name' => $employee->getLastName(),
                'full_name' => $employee->getFullName(),
                'document_type' => $employee->getDocumentType(),
                'document_number' => $employee->getDocumentNumber(),
                'birth_date' => $employee->getBirthDate(),
                'gender' => $employee->getGender(),
                'hire_date' => $employee->getHireDate(),
                'termination_date' => $employee->getTerminationDate(),
                'status' => $employee->getStatus(),
                'address' => $employee->getAddresses(),
                'contact' => $employee->getContacts(),
                'bank_accounts' => $employee->getBankAccounts(),
                'created_at' => $employee->getCreatedAt(),
                'updated_at' => $employee->getUpdatedAt(),
            ];
        })->toArray();
    }
}
