<?php

namespace App\Application\Auth\UseCases;

use App\Models\Employee;
use Illuminate\Validation\ValidationException;

class MobileLoginUseCase
{
    /**
     * Execute the mobile login use case.
     *
     *
     * @throws ValidationException
     */
    public function execute(string $documentNumber, string $password): array
    {
        // Find active employee by document number
        $employee = Employee::where('document_number', trim($documentNumber))
            ->where('status', 'active')
            ->first();

        if (! $employee) {
            throw ValidationException::withMessages([
                'document_number' => ['The provided document number is incorrect or the employee is inactive.'],
            ]);
        }

        // Verify password (which is the document number)
        if ($password !== $employee->document_number) {
            throw ValidationException::withMessages([
                'password' => ['The password provided is incorrect.'],
            ]);
        }

        // Load relations
        $employee->load(['company', 'jobPosition']);

        // Generate Sanctum token
        $token = $employee->createToken('mobile-auth-token')->plainTextToken;

        return [
            'employee' => [
                'id' => $employee->id,
                'first_name' => $employee->first_name,
                'last_name' => $employee->last_name,
                'full_name' => trim($employee->first_name.' '.$employee->last_name),
                'document_number' => $employee->document_number,
                'company' => $employee->company ? [
                    'id' => $employee->company->id,
                    'name' => $employee->company->name,
                ] : null,
                'job_position' => $employee->jobPosition ? [
                    'id' => $employee->jobPosition->id,
                    'name' => $employee->jobPosition->name,
                    'code' => $employee->jobPosition->code,
                ] : null,
            ],
            'token' => $token,
        ];
    }
}
