<?php

namespace App\Http\Controllers\Api\FileType;

use App\Application\FileType\Services\FileTypeService;
use App\Domain\Entities\FileType\CreateFileTypeData;
use App\Domain\Entities\FileType\UpdateFileTypeData;
use App\Http\Controllers\Controller;
use App\Http\Requests\FileType\StoreFileTypeRequest;
use App\Http\Requests\FileType\UpdateFileTypeRequest;
use Illuminate\Http\JsonResponse;

class FileTypeCrudController extends Controller
{
    public function __construct(
        private readonly FileTypeService $fileTypeService
    ) {
    }

    public function index(): JsonResponse
    {
        $fileTypes = $this->fileTypeService->index();

        return response()->json(array_map(fn($fileType) => $fileType->toPrimitives(), $fileTypes));
    }

    public function store(StoreFileTypeRequest $request): JsonResponse
    {
        $dto = CreateFileTypeData::fromArray($request->validated());
        $fileType = $this->fileTypeService->create($dto);

        return response()->json($fileType->toPrimitives(), 201);
    }

    public function show(int $id): JsonResponse
    {
        $fileType = $this->fileTypeService->show($id);

        if (!$fileType) {
            return response()->json(['message' => 'Not found'], 404);
        }

        return response()->json($fileType->toPrimitives());
    }

    public function update(UpdateFileTypeRequest $request, int $id): JsonResponse
    {
        $dto = UpdateFileTypeData::fromArray($request->validated());
        $fileType = $this->fileTypeService->update($id, $dto);

        return response()->json($fileType->toPrimitives());
    }

    public function destroy(int $id): JsonResponse
    {
        $this->fileTypeService->destroy($id);

        return response()->json(null, 204);
    }
}
