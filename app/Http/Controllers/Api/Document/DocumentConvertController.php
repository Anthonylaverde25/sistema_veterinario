<?php

namespace App\Http\Controllers\API\Document;

use App\Application\Document\UseCases\ConvertDocumentUseCase;
use App\Http\Controllers\Controller;
use App\Http\Resources\Document\DocumentResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use InvalidArgumentException;

/**
 * Controlador invocable que convierte un albarán entregado en una factura.
 *
 * POST /api/documents/{id}/convert
 */
class DocumentConvertController extends Controller
{
    public function __construct(
        private readonly ConvertDocumentUseCase $convertUseCase,
    ) {}

    public function __invoke(Request $request, int $id): JsonResponse|DocumentResource
    {
        try {
            $numberSeriesId = $request->input('number_series_id');
            $statusKey = $request->input('status_key', 'issued');
            $partnerData = $request->input('partner_data');

            $invoice = $this->convertUseCase->execute($id, Auth::id(), $numberSeriesId, $statusKey, $partnerData);

            return (new DocumentResource($invoice))
                ->response()
                ->setStatusCode(201);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
