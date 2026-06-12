<?php

namespace App\Application\Users\UseCases\CRUD;

use App\Domain\Entities\Users\DTOs\CreateUserData;
use App\Domain\Entities\Users\User;
use App\Domain\Interfaces\Users\UserRepositoryInterface;
use App\Infrastructure\Events\Users\UserCreated;

class CreateUserUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $repository
    ) {}

    public function execute(array $data): User
    {
        $user = User::create(CreateUserData::fromArray($data));

        $savedUser = $this->repository->store($user);

        $userModel = \App\Models\User::find($savedUser->getId());

        if ($userModel) {
            $employee = \App\Models\Employee::create([
                'company_id' => $userModel->active_company_id ?? (auth()->user()->active_company_id ?? 1),
                'department_id' => $data['department_id'],
                'job_position_id' => $data['job_position_id'],
                'first_name' => $userModel->name,
                'last_name' => $userModel->last_name,
                'document_type' => $data['document_type'],
                'document_number' => $data['document_number'],
                'hire_date' => now()->format('Y-m-d'),
                'status' => 'active',
            ]);

            $userModel->update(['employee_id' => $employee->id]);
            $userModel->authorizedEmployees()->syncWithoutDetaching([$employee->id]);

            $savedUser = $this->repository->show($userModel->id);
        }

        // Dispatch event
        event(new UserCreated($savedUser));

        return $savedUser;
    }
}
