<?php

namespace App\Http\Controllers\Api\Document;

use App\Application\Document\UseCases\RectifyDocumentUseCase;
use App\Http\Controllers\Controller;
use App\Http\Requests\Document\RectifyDocumentRequest;
use App\Http\Resources\Document\DocumentResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use InvalidArgumentException;

/**
 * Controlador invocable para rectificar/anular una factura o ticket de venta.
 * Genera una factura rectificativa (CRN).
 *
 * POST /api/documents/{id}/rectify
 */
class DocumentRectifyController extends Controller
{
    public function __construct(
        private readonly RectifyDocumentUseCase $rectifyUseCase,
    ) {}

    public function __invoke(RectifyDocumentRequest $request, int $id): JsonResponse|DocumentResource
    {
        try {

            $numberSeriesId = $request->input('number_series_id') ? (int) $request->input('number_series_id') : null;
            $note = $request->input('user_note');
            $reasonId = $request->input('reason_id') ? (int) $request->input('reason_id') : null;
            $rectificationTypeId = $request->input('rectification_type_id') ? (int) $request->input('rectification_type_id') : null;
            $rectificationModalityId = $request->input('rectification_modality_id') ? (int) $request->input('rectification_modality_id') : null;
            $serialComments = $request->input('serial_comments') ?? null;
            $userId = Auth::id() ?? 1;

            $rectifiedDocument = $this->rectifyUseCase->execute(
                sourceId: $id,
                numberSeriesId: $numberSeriesId,
                note: $note,
                reasonId: $reasonId,
                userId: $userId,
                rectificationTypeId: $rectificationTypeId,
                rectificationModalityId: $rectificationModalityId,
                serialComments: $serialComments
            );

            return (new DocumentResource($rectifiedDocument))
                ->response()
                ->setStatusCode(201);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
