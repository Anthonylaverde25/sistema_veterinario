<?php

namespace App\Http\Controllers\API\Document;

use App\Application\Document\DTOs\PartialConversionData;
use App\Application\Document\UseCases\ConvertDocumentUseCase;
use App\Http\Controllers\Controller;
use App\Http\Resources\Document\DocumentResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use InvalidArgumentException;

/**
 * Controlador invocable que convierte un documento origen (albarán/presupuesto) en su sucesor.
 * Soporta conversiones totales o parciales.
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
            $data = PartialConversionData::fromRequest($request->all(), $id, Auth::id());
            $newDocument = $this->convertUseCase->execute($data);

            return (new DocumentResource($newDocument))
                ->response()
                ->setStatusCode(201);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
