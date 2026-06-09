<?php

namespace App\Http\Controllers\Api\Document;

use App\Application\Document\UseCases\RectifyDocumentUseCase;
use App\Http\Controllers\Controller;
use App\Http\Requests\Document\RectifyDocumentRequest;
use App\Http\Resources\Document\DocumentResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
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
            $reasonId = $request['reason_id'] ? (int) $request['reason_id'] : null;
            $userId = Auth::id() ?? 1;

            $rectifiedDocument = $this->rectifyUseCase->execute($id, $numberSeriesId, $note, $userId, $reasonId);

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
