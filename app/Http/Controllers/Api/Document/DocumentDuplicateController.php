<?php

namespace App\Http\Controllers\API\Document;

use App\Application\Document\Services\DocumentService;
use App\Http\Controllers\Controller;
use App\Http\Resources\Document\DocumentResource;
use Illuminate\Http\JsonResponse;
use InvalidArgumentException;

class DocumentDuplicateController extends Controller
{
    public function __construct(
        private readonly DocumentService $documentService
    ) {}

    public function __invoke(int $id): JsonResponse|DocumentResource
    {
        try {
            $document = $this->documentService->duplicate($id);

            return new DocumentResource($document);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
            ], 422);
        }
    }
}
