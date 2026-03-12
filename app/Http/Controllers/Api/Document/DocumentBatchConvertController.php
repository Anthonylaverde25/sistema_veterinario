<?php
declare(strict_types=1);

namespace App\Http\Controllers\API\Document;

use App\Application\Document\DTOs\BatchConvertDocumentsData;
use App\Application\Document\UseCases\BatchConvertDocumentsUseCase;
use App\Http\Controllers\Controller;
use App\Http\Resources\Document\DocumentResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use InvalidArgumentException;

/**
 * Controlador para la facturación agrupada de múltiples albaranes.
 *
 * POST /api/documents/batch-convert
 */
class DocumentBatchConvertController extends Controller
{
    public function __construct(
        private readonly BatchConvertDocumentsUseCase $batchConvertUseCase,
    ) {
    }

    public function __invoke(Request $request): JsonResponse|DocumentResource
    {
        try {
            $data = BatchConvertDocumentsData::fromRequest($request->all(), Auth::id());
            $invoice = $this->batchConvertUseCase->execute($data);

            return (new DocumentResource($invoice))
                ->response()
                ->setStatusCode(201);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Ocurrió un error inesperado durante la facturación por lotes.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
