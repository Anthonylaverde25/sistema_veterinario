<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\FileType;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Application\FileType\Services\FileTypeService;
use App\Domain\Entities\FileType\CreateFileTypeData;
use App\Domain\Entities\FileType\UpdateFileTypeData;

class FileTypeController extends Controller
{
    public function __construct(
        private readonly FileTypeService $fileTypeService
    ) {
    }
    /**
     * Display a listing of the resource.
     */
    public function index(): JsonResponse
    {
        $fileTypes = $this->fileTypeService->index();
        return response()->json(array_map(fn($ft) => $ft->toPrimitives(), $fileTypes));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $dto = new CreateFileTypeData(
            name: $validated['name'],
            description: $validated['description'] ?? null,
            isActive: $validated['is_active'] ?? true,
        );

        $fileType = $this->fileTypeService->create($dto);

        return response()->json($fileType->toPrimitives(), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id): JsonResponse
    {
        $fileType = $this->fileTypeService->show($id);

        if (!$fileType) {
            return response()->json(['message' => 'Not found'], 404);
        }

        return response()->json($fileType->toPrimitives());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $dto = new UpdateFileTypeData(
            name: $validated['name'] ?? null,
            description: array_key_exists('description', $validated) ? $validated['description'] : null,
            isActive: $validated['is_active'] ?? null,
        );

        $fileType = $this->fileTypeService->update($id, $dto);

        return response()->json($fileType->toPrimitives());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id): JsonResponse
    {
        $this->fileTypeService->destroy($id);
        return response()->json(null, 204);
    }
}
