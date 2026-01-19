<?php
declare(strict_types=1);

namespace App\Application\Auth\UseCases\service;

use App\Application\Auth\UseCases\LoginUseCase;
use App\Application\Auth\UseCases\LogoutUseCase;
use Illuminate\Http\Request;

final class AuthService
{
    public function __construct(
        private readonly LoginUseCase $loginUseCase,
        private readonly LogoutUseCase $logoutUseCase,
    ) {
    }

    /**
     * Authenticate user and generate token
     * 
     * @param array $credentials
     * @return array ['user' => User, 'token' => string]
     */
    public function login(array $credentials): array
    {
        return $this->loginUseCase->execute(
            email: $credentials['email'],
            password: $credentials['password']
        );
    }

    /**
     * Logout user and revoke current token
     * 
     * @param Request $request
     * @return bool
     */
    public function logout(Request $request): bool
    {
        return $this->logoutUseCase->execute($request);
    }
}
