<?php

namespace App\Application\Pos\UseCases;

use App\Domain\Entities\Users\User as UserEntity;
use App\Models\User as UserModel;
use Illuminate\Support\Facades\Cache;

/**
 * Intercambia un token de lanzamiento por una sesión de POS definitiva.
 */
class AuthenticatePosWithTokenUseCase
{
    /**
     * @param string $launchToken
     * @return array{user: UserEntity, token: string}|null
     */
    public function execute(string $launchToken): ?array
    {
        $cacheKey = "pos_lt:{$launchToken}";

        // Pull: lee el valor y lo elimina atómicamente de la cache
        $tokenData = Cache::pull($cacheKey);

        if (! $tokenData) {
            return null; // Token inválido o expirado
        }

        // Recuperar el usuario modelo
        $userModel = UserModel::find($tokenData['user_id']);

        if (! $userModel) {
            return null;
        }

        // Convertir al domain entity como lo espera el flujo del ERP
        $userEntity = $userModel->toEntity();

        return [
            'user' => $userEntity,
            'token' => $tokenData['token'],
        ];
    }
}
