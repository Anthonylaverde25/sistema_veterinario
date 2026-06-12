<?php

namespace App\Application\Users\UseCases\service;

use App\Application\Users\UseCases\Actions\ActivateUserAction;
use App\Application\Users\UseCases\Actions\AssociateEmployeesAction;
use App\Application\Users\UseCases\Actions\ChangePasswordAction;
use App\Application\Users\UseCases\Actions\DeactivateUserAction;
use App\Application\Users\UseCases\Actions\VerifyEmailAction;
use App\Domain\Entities\Users\User;

final class UserActionsService
{
    public function __construct(
        private readonly ActivateUserAction $activateUserAction,
        private readonly DeactivateUserAction $deactivateUserAction,
        private readonly ChangePasswordAction $changePasswordAction,
        private readonly VerifyEmailAction $verifyEmailAction,
        private readonly AssociateEmployeesAction $associateEmployeesAction,
    ) {}

    public function activate(int $id): User
    {
        return $this->activateUserAction->execute($id);
    }

    public function deactivate(int $id): User
    {
        return $this->deactivateUserAction->execute($id);
    }

    public function changePassword(int $id, string $newPassword): User
    {
        return $this->changePasswordAction->execute($id, $newPassword);
    }

    public function verifyEmail(int $id): User
    {
        return $this->verifyEmailAction->execute($id);
    }

    public function associateEmployees(int $id, array $employeeIds): User
    {
        return $this->associateEmployeesAction->execute($id, $employeeIds);
    }
}
