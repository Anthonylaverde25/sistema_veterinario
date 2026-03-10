<?php

namespace App\Http\Controllers\API\Document;

use App\Application\Document\UseCases\ConvertQuoteToPurchaseOrderUseCase;
use App\Http\Controllers\Controller;
use App\Http\Resources\Document\DocumentResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use InvalidArgumentException;

/**
 * Controlador que convierte un presupuesto de venta en un pedido de compra en borrador.
 * 
 * POST /api/documents/{id}/convert-to-purchase
 */
class DocumentConvertToPurchaseController extends Controller
{
    public function __construct(
        private readonly ConvertQuoteToPurchaseOrderUseCase $convertUseCase,
    ) {
    }

    public function __invoke(Request $request, int $id): JsonResponse|DocumentResource
    {
        try {
            $purchaseOrder = $this->convertUseCase->execute($id, Auth::id());
            
            return (new DocumentResource($purchaseOrder))
                ->response()
                ->setStatusCode(201);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error al convertir el presupuesto a orden de compra.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
