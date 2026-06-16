<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Mobile;

use App\Application\Mobile\Routes\UseCases\GetMobileRoutesUseCase;
use App\Application\Mobile\Routes\UseCases\UpdateMobileDeliveryStatusUseCase;
use App\Application\Mobile\Routes\UseCases\UpdateMobileRouteStatusUseCase;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MobileRouteController extends Controller
{
    public function index(Request $request, GetMobileRoutesUseCase $useCase): JsonResponse
    {
        $employeeId = (int) Auth::id(); // Sanctum authenticated user ID
        $data = $useCase->execute($employeeId);

        return response()->json(['data' => $data]);
    }

    public function updateStatus(Request $request, int $id, UpdateMobileRouteStatusUseCase $useCase): JsonResponse
    {
        $validated = $request->validate([
            'status' => 'required|string|in:in_progress,completed',
        ]);

        $employeeId = (int) Auth::id();
        $data = $useCase->execute($id, $employeeId, $validated['status']);

        return response()->json(['data' => $data]);
    }

    public function updateDeliveryStatus(
        Request $request,
        int $id,
        int $documentId,
        UpdateMobileDeliveryStatusUseCase $useCase
    ): JsonResponse {
        $validated = $request->validate([
            'delivery_status' => 'required|string|in:pending,delivered,failed,rescheduled',
            'delivery_notes' => 'nullable|string|max:1000',
        ]);

        $employeeId = (int) Auth::id();
        $data = $useCase->execute($id, $documentId, $employeeId, $validated['delivery_status'], $validated['delivery_notes'] ?? null);

        return response()->json(['data' => $data]);
    }
}
