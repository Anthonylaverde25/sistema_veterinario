<?php

namespace App\Application\Auth\UseCases;

use App\Domain\Entities\Users\User;
use App\Domain\Interfaces\Users\UserRepositoryInterface;
use App\Services\Admin\TenantModuleService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly TenantModuleService $tenantModuleService
    ) {}

    /**
     * Execute login use case
     *
     * @return array ['user' => User, 'token' => string]
     *
     * @throws ValidationException
     */
    public function execute(string $email, string $password, ?string $employeeLegajo = null): array
    {
        // Find user by email
        $user = $this->userRepository->findByEmail($email);

        if (! $user) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Get the Eloquent model for token generation
        $userModel = $user->toModel();

        // Verify password
        if (! Hash::check($password, $userModel->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Set active company if not set
        if (! $userModel->active_company_id) {
            $firstCompany = $userModel->companies()->first();
            if ($firstCompany) {
                $userModel->update(['active_company_id' => $firstCompany->id]);
            }
        }

        // Check if the user is a physical terminal
        /** @var \App\Models\Role|null $role */
        $role = $userModel->role()->first();

        if ($role !== null && $role->code === 'terminal_pos') {
            if ($employeeLegajo === null || trim($employeeLegajo) === '') {
                return [
                    'requires_legajo' => true,
                ];
            }

            $activeCompanyId = $userModel->active_company_id;

            // Find active employee by document number (legajo) in the active company
            $employee = \App\Models\Employee::where('company_id', $activeCompanyId)
                ->where('document_number', trim($employeeLegajo))
                ->where('status', 'active')
                ->first();

            if (! $employee) {
                throw ValidationException::withMessages([
                    'employee_legajo' => ['El legajo proporcionado no está activo o no pertenece a esta empresa.'],
                ]);
            }

            // Check if employee is authorized for this terminal
            $isAuthorized = $userModel->authorizedEmployees()
                ->where('employees.id', $employee->id)
                ->exists();

            if (! $isAuthorized) {
                throw ValidationException::withMessages([
                    'employee_legajo' => ['El legajo no está autorizado para operar en esta terminal.'],
                ]);
            }

            // Generate Sanctum token
            $token = $userModel->createToken('auth-token')->plainTextToken;

            // Return user entity with loaded relations and cashier metadata
            $userEntity = \App\Domain\Entities\Users\User::fromPrimitives(
                $userModel->fresh(['role', 'companies', 'authorizedEmployees'])
            );

            // Resolve tenant
            $tenant = request()->attributes->get('tenant');
            if (! $tenant instanceof \App\Models\Admin\Tenant) {
                $currentDatabase = config('database.connections.tenant.database');
                if ($currentDatabase) {
                    $tenant = \App\Models\Admin\Tenant::on('admin')
                        ->where('db_database', $currentDatabase)
                        ->first();
                }
            }

            $modules = [
                'available' => $tenant ? $this->tenantModuleService->getAvailableModules() : [],
                'licensed' => ($tenant && $userModel->active_company_id)
                    ? $this->tenantModuleService->getLicensedModuleCodes($tenant->id, $userModel->active_company_id)
                    : [],
            ];

            return [
                'user' => $userEntity,
                'token' => $token,
                'modules' => $modules,
                'cashier' => [
                    'id' => $employee->id,
                    'first_name' => $employee->first_name,
                    'last_name' => $employee->last_name,
                    'full_name' => trim($employee->first_name.' '.$employee->last_name),
                    'document_number' => $employee->document_number,
                ],
            ];
        }

        // Resolve tenant
        $tenant = request()->attributes->get('tenant');
        if (! $tenant instanceof \App\Models\Admin\Tenant) {
            $currentDatabase = config('database.connections.tenant.database');
            if ($currentDatabase) {
                $tenant = \App\Models\Admin\Tenant::on('admin')
                    ->where('db_database', $currentDatabase)
                    ->first();
            }
        }

        $modules = [
            'available' => $tenant ? $this->tenantModuleService->getAvailableModules() : [],
            'licensed' => ($tenant && $userModel->active_company_id)
                ? $this->tenantModuleService->getLicensedModuleCodes($tenant->id, $userModel->active_company_id)
                : [],
        ];

        // Normal user flow
        $token = $userModel->createToken('auth-token')->plainTextToken;
        $userEntity = \App\Domain\Entities\Users\User::fromPrimitives(
            $userModel->fresh(['role', 'companies'])
        );

        return [
            'user' => $userEntity,
            'token' => $token,
            'modules' => $modules,
        ];
    }
}
