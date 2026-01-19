<?php

namespace App\Application\Auth\UseCases;

use App\Domain\Entities\Users\User;
use App\Domain\Interfaces\Users\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {
    }

    /**
     * Execute login use case
     * 
     * @param string $email
     * @param string $password
     * @return array ['user' => User, 'token' => string]
     * @throws ValidationException
     */
    public function execute(string $email, string $password): array
    {
        // Find user by email
        try {
            $user = $this->userRepository->findByEmailOrFail($email);
        } catch (\Exception $e) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Get the Eloquent model for token generation
        $userModel = $this->userRepository->toModel($user);

        // Verify password
        if (!Hash::check($password, $userModel->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Generate Sanctum token
        $token = $userModel->createToken('auth-token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }
}
