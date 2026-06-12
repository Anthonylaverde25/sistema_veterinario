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

    /**
     * Get active tenant modules configuration
     */
    public function modules(Request $request): JsonResponse
    {
        $user = $request->user();
        $tenant = $request->attributes->get('tenant');
        if (! $tenant instanceof \App\Models\Admin\Tenant) {
            $currentDatabase = config('database.connections.tenant.database');
            if ($currentDatabase) {
                $tenant = \App\Models\Admin\Tenant::on('admin')
                    ->where('db_database', $currentDatabase)
                    ->first();
            }
        }

        $tenantModuleService = app(\App\Services\Admin\TenantModuleService::class);

        return response()->json([
            'available' => $tenant ? $tenantModuleService->getAvailableModules() : [],
            'licensed' => ($tenant && $user->active_company_id)
                ? $tenantModuleService->getLicensedModuleCodes($tenant->id, $user->active_company_id)
                : [],
        ]);
    }
}
