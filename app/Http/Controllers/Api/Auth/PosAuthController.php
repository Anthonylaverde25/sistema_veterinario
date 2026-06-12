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

    /**
     * Unlock POS terminal using cashier legajo.
     */
    public function unlockCashier(Request $request): JsonResponse
    {
        $request->validate([
            'employee_legajo' => 'required|string',
        ]);

        $userModel = $request->user();
        if ($userModel === null) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $employeeLegajo = $request->input('employee_legajo');

        // Check if the user is a physical terminal
        /** @var \App\Models\Role|null $role */
        $role = $userModel->role()->first();
        if ($role === null || $role->code !== 'terminal_pos') {
            return response()->json([
                'message' => 'Este usuario no es una terminal POS.',
            ], 403);
        }

        $activeCompanyId = $userModel->active_company_id;

        // Find active employee by document number (legajo) in the active company
        $employee = \App\Models\Employee::where('company_id', $activeCompanyId)
            ->where('document_number', trim($employeeLegajo))
            ->where('status', 'active')
            ->first();

        if (! $employee) {
            return response()->json([
                'errors' => [
                    'employee_legajo' => ['El legajo proporcionado no está activo o no pertenece a esta empresa.'],
                ],
            ], 422);
        }

        // Check if employee is authorized for this terminal
        $isAuthorized = $userModel->authorizedEmployees()
            ->where('employees.id', $employee->id)
            ->exists();

        if (! $isAuthorized) {
            return response()->json([
                'errors' => [
                    'employee_legajo' => ['El legajo no está autorizado para operar en esta terminal.'],
                ],
            ], 422);
        }

        return response()->json([
            'cashier' => [
                'id' => $employee->id,
                'first_name' => $employee->first_name,
                'last_name' => $employee->last_name,
                'full_name' => trim($employee->first_name.' '.$employee->last_name),
                'document_number' => $employee->document_number,
            ],
        ], 200);
    }
}
