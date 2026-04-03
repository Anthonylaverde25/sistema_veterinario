<?php

namespace App\Application\Pos\UseCases;

use App\Models\User as UserModel;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * Genera un token de lanzamiento de un solo uso para una sesión de POS.
 */
class GeneratePosLaunchTokenUseCase
{
    /**
     * @param UserModel $user
     * @return array{launch_token: string, expires_in: int}
     */
    public function execute(UserModel $user): array
    {
        // 1. Crear código de lanzamiento opaco y seguro
        $launchToken = Str::random(32);

        // 2. Generar el nuevo token de Sanctum para la sesión del POS
        $posToken = $user->createToken('pos-session')->plainTextToken;

        // 3. Almacenar el token Sanctum en Cache, usando el $launchToken como llave
        // TTL de 60 segundos por seguridad
        $ttl = 60;
        Cache::put("pos_lt:{$launchToken}", [
            'token' => $posToken,
            'user_id' => $user->id,
        ], $ttl);

        return [
            'launch_token' => $launchToken,
            'expires_in' => $ttl,
        ];
    }
}
