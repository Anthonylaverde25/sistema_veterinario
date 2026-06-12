<?php

namespace App\Http\Controllers\Api\Auth;

use App\Application\Auth\UseCases\service\AuthService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\Auth\AuthResource;
use App\Http\Resources\Users\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private readonly AuthService $authService
    ) {}

    /**
     * Handle user login
     */
    public function login(LoginRequest $request): JsonResponse|AuthResource
    {
        $result = $this->authService->login($request->validated());

        if (isset($result['requires_legajo']) && $result['requires_legajo'] === true) {
            return response()->json([
                'requires_legajo' => true,
                'message' => 'Desafío de legajo requerido.',
            ], 200);
        }

        return new AuthResource($result);
    }

    /**
     * Get the authenticated user profile
     */
    public function me(Request $request): UserResource
    {
        $user = $this->authService->me($request);

        return new UserResource($user);
    }

    /**
     * Handle user logout
     */
    public function logout(Request $request): JsonResponse
    {
        $this->authService->logout($request);

        return response()->json([
            'message' => 'Successfully logged out',
        ], 200);
    }
}
