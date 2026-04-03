<?php

namespace App\Http\Controllers\Api\Auth;

use App\Application\Pos\UseCases\AuthenticatePosWithTokenUseCase;
use App\Application\Pos\UseCases\GeneratePosLaunchTokenUseCase;
use App\Http\Controllers\Controller;
use App\Http\Resources\Auth\AuthResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PosAuthController extends Controller
{
    public function __construct(
        private readonly GeneratePosLaunchTokenUseCase $generateTokenUseCase,
        private readonly AuthenticatePosWithTokenUseCase $authenticateUseCase
    ) {}

    /**
     * Generar un token de lanzamiento de un solo uso para la sesión POS.
     *
     * @return JsonResponse
     */
    public function generateLaunchToken(Request $request): JsonResponse
    {
        $result = $this->generateTokenUseCase->execute($request->user());

        return response()->json([
            'data' => $result,
        ]);
    }

    /**
     * Autenticar al POS usando el token de lanzamiento.
     *
     * @return AuthResource|JsonResponse
     */
    public function authenticateWithToken(Request $request): AuthResource|JsonResponse
    {
        $request->validate([
            'launch_token' => 'required|string',
        ]);

        $result = $this->authenticateUseCase->execute($request->input('launch_token'));

        if (! $result) {
            return response()->json([
                'message' => 'Token de lanzamiento inválido, consumido o expirado.',
            ], 401);
        }

        return new AuthResource($result);
    }
}
