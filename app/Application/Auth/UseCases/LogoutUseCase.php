<?php

namespace App\Application\Auth\UseCases;

use Illuminate\Http\Request;

class LogoutUseCase
{
    /**
     * Execute logout use case
     */
    public function execute(Request $request): bool
    {
        // Revoke current user's token
        $request->user()->currentAccessToken()->delete();

        return true;
    }
}
