<?php

namespace App\Http\Controllers\Api\V1\Pos;

use App\Application\UseCases\Pos\ProcessPosCheckoutUseCase;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pos\StorePosTicketRequest;
use App\Http\Resources\Document\DocumentResource;
use Illuminate\Http\JsonResponse;

class PosCheckoutController extends Controller
{
    public function __construct(
        private readonly ProcessPosCheckoutUseCase $checkoutUseCase
    ) {}

    public function store(StorePosTicketRequest $request): JsonResponse|DocumentResource
    {
        try {
            $document = $this->checkoutUseCase->execute($request->validated());

            return (new DocumentResource($document))
                ->additional(['message' => 'Ticket created successfully'])
                ->response()
                ->setStatusCode(201);
                
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error processing POS checkout',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
