<?php

namespace App\Http\Controllers\Api\Auth;

use App\Application\Auth\UseCases\MobileLoginUseCase;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\MobileLoginRequest;
use App\Http\Resources\Auth\MobileAuthResource;

class MobileAuthController extends Controller
{
    public function __construct(
        private readonly MobileLoginUseCase $loginUseCase
    ) {}

    /**
     * Handle mobile employee login.
     */
    public function login(MobileLoginRequest $request): MobileAuthResource
    {
        $credentials = $request->validated();

        $result = $this->loginUseCase->execute(
            documentNumber: $credentials['document_number'],
            password: $credentials['password']
        );

        return new MobileAuthResource($result);
    }
}
