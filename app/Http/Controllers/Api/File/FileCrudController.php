<?php

namespace App\Http\Controllers\Api\File;

use App\Application\File\Services\FileService;
use App\Http\Controllers\Controller;
use App\Http\Requests\File\IndexFileRequest;
use App\Http\Requests\File\StoreFileRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FileCrudController extends Controller
{
    public function __construct(
        private readonly FileService $fileService
    ) {
    }

    public function index(IndexFileRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $files = $this->fileService->index(
            $validated['fileable_type'],
            (int) $validated['fileable_id']
        );

        return response()->json(array_map(fn($file) => $file->toArray(), $files));
    }

    public function store(StoreFileRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $fileEntity = $this->fileService->upload(
            fileableType: $validated['fileable_type'],
            fileableId: (int) $validated['fileable_id'],
            file: $request->file('file'),
            fileTypeId: isset($validated['file_type_id']) ? (int) $validated['file_type_id'] : null
        );

        return response()->json($fileEntity->toArray(), 201);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->fileService->destroy($id);

        return response()->json(null, 204);
    }

    public function download(int $id): StreamedResponse
    {
        $fileEntity = $this->fileService->download($id);

        if (!$fileEntity) {
            abort(404, 'File record not found.');
        }

        if (!Storage::disk('public')->exists($fileEntity->getFilePath())) {
            abort(404, 'File not found physically on disk.');
        }

        return Storage::disk('public')->download($fileEntity->getFilePath(), $fileEntity->getFileName());
    }

    public function view(int $id): StreamedResponse
    {
        $fileEntity = $this->fileService->download($id);

        if (!$fileEntity) {
            abort(404, 'File record not found.');
        }

        if (!Storage::disk('public')->exists($fileEntity->getFilePath())) {
            abort(404, 'File not found physically on disk.');
        }

        return Storage::disk('public')->response($fileEntity->getFilePath(), $fileEntity->getFileName(), [
            'Content-Disposition' => 'inline; filename="' . $fileEntity->getFileName() . '"'
        ]);
    }

    public function previewJson(int $id): JsonResponse
    {
        try {
            $data = $this->fileService->previewJson($id);

            return response()->json($data);
        } catch (\Exception $e) {
            $code = $e->getCode() ?: 500;
            if (!is_int($code) || $code < 100 || $code > 599) {
                $code = 500;
            }

            return response()->json(['error' => $e->getMessage()], $code);
        }
    }
}
