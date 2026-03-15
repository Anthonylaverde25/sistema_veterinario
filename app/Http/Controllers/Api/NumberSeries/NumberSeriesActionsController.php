<?php

namespace App\Http\Controllers\API\NumberSeries;

use App\Application\NumberSeries\Services\NumberSeriesService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class NumberSeriesActionsController extends Controller
{
    public function __construct(
        private readonly NumberSeriesService $numberSeriesService
    ) {}

    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->numberSeriesService->delete($id);

        return response()->json([
            'message' => 'Number series deleted successfully',
            'deleted' => $deleted,
        ], 200);
    }
}
