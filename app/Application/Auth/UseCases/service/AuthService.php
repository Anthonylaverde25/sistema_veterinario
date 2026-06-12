<?php

declare(strict_types=1);

namespace App\Application\Auth\UseCases\service;

use App\Application\Auth\UseCases\GetMeUseCase;
use App\Application\Auth\UseCases\LoginUseCase;
use App\Application\Auth\UseCases\LogoutUseCase;
use App\Domain\Entities\Users\User;
use Illuminate\Http\Request;

final class AuthService
{
    public function __construct(
        private readonly LoginUseCase $loginUseCase,
        private readonly LogoutUseCase $logoutUseCase,
        private readonly GetMeUseCase $getMeUseCase,
    ) {}

    /**
     * Authenticate user and generate token
     *
     * @return array ['user' => User, 'token' => string]
     */
    public function login(array $credentials): array
    {
        return $this->loginUseCase->execute(
            email: $credentials['email'],
            password: $credentials['password'],
            employeeLegajo: $credentials['employee_legajo'] ?? null
        );
    }

    /**
     * Logout user and revoke current token
     */
    public function logout(Request $request): bool
    {
        return $this->logoutUseCase->execute($request);
    }

    /**
     * Get the authenticated user profile
     */
    public function me(Request $request): User
    {
        return $this->getMeUseCase->execute($request);
    }
}
