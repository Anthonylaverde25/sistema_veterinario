<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\Auth\AuthResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class PosAuthController extends Controller
{
    /**
     * Generar un token de lanzamiento de un solo uso para la sesión POS.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function generateLaunchToken(Request $request)
    {
        $user = $request->user();

        // 1. Crear código de lanzamiento opaco y seguro
        $launchToken = Str::random(32);

        // 2. Generar el nuevo token de Sanctum para la sesión del POS
        $posToken = $user->createToken('pos-session')->plainTextToken;

        // 3. Almacenar el token Sanctum en Cache, usando el $launchToken como llave
        // Tiene un TTL (Time to Live) de 60 segundos
        Cache::put("pos_lt:{$launchToken}", [
            'token' => $posToken,
            'user_id' => $user->id,
        ], 60);

        return response()->json([
            'data' => [
                'launch_token' => $launchToken,
                'expires_in' => 60,
            ],
        ]);
    }

    /**
     * Autenticar al POS usando el token de lanzamiento.
     *
     * @return AuthResource|\Illuminate\Http\JsonResponse
     */
    public function authenticateWithToken(Request $request)
    {
        $request->validate([
            'launch_token' => 'required|string',
        ]);

        $launchToken = $request->input('launch_token');
        $cacheKey = "pos_lt:{$launchToken}";

        // Pull: lee el valor y lo elimina atómicamente de la cache
        $tokenData = Cache::pull($cacheKey);

        if (! $tokenData) {
            return response()->json([
                'message' => 'Token de lanzamiento inválido, consumido o expirado.',
            ], 401);
        }

        // Recuperar el usuario (el POS AuthResource requiere un user domain entity)
        $userModel = \App\Models\User::find($tokenData['user_id']);

        if (! $userModel) {
            return response()->json([
                'message' => 'Usuario no encontrado asociado al token.',
            ], 404);
        }

        // Convertir al domain entity como lo espera AuthResource
        $userEntity = $userModel->toEntity();

        return new AuthResource([
            'user' => $userEntity,
            'token' => $tokenData['token'],
        ]);
    }
}
