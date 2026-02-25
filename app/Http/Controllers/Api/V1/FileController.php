<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Application\File\Services\FileService;
use App\Domain\Entities\File\UploadFileData;
use App\Imports\DataImport;
use Maatwebsite\Excel\Facades\Excel;

class FileController extends Controller
{
    public function __construct(
        private readonly FileService $fileService
    ) {
    }
    /**
     * Display a listing of the resource for a specific polymorphic model.
     */
    public function index(Request $request, string $fileable_type, string $fileable_id): JsonResponse
    {
        // Inject route parameters into the request for validation
        $request->merge([
            'fileable_type' => $fileable_type,
            'fileable_id' => $fileable_id,
        ]);

        $validated = $request->validate([
            'fileable_type' => ['required', 'string', Rule::in(['department'])],
            'fileable_id' => 'required|integer',
        ]);

        // Map simplified types to full class names
        $modelClass = match ($validated['fileable_type']) {
            'department' => \App\Models\Department::class,
            default => \App\Models\Department::class,
        };

        $files = $this->fileService->index($modelClass, $validated['fileable_id']);

        return response()->json(array_map(fn($f) => $f->toPrimitives(), $files));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, string $fileable_type, string $fileable_id): JsonResponse
    {
        // Inject route parameters into the request for validation
        $request->merge([
            'fileable_type' => $fileable_type,
            'fileable_id' => $fileable_id,
        ]);

        $validated = $request->validate([
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,csv,jpg,jpeg,png|max:10240', // 10MB limit
            'file_type_id' => 'nullable|exists:file_types,id',
            'fileable_type' => ['required', 'string', Rule::in(['department'])],
            'fileable_id' => 'required|integer',
        ]);

        $modelClass = match ($validated['fileable_type']) {
            'department' => \App\Models\Department::class,
            default => \App\Models\Department::class,
        };

        $dto = new UploadFileData(
            fileableType: $modelClass,
            fileableId: $validated['fileable_id'],
            file: $request->file('file'),
            fileTypeId: $validated['file_type_id'] ?? null
        );

        $fileEntity = $this->fileService->upload($dto);

        return response()->json($fileEntity->toPrimitives(), 201);
    }

    /**
     * Remove the specified resource from storage.
     */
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

    /**
     * View the file inline.
     */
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

    /**
     * Preview the file as JSON data.
     */
    public function previewJson(int $id): JsonResponse
    {
        $fileEntity = $this->fileService->download($id);

        if (!$fileEntity) {
            abort(404, 'File record not found.');
        }

        if (!Storage::disk('public')->exists($fileEntity->getFilePath())) {
            abort(404, 'File not found physically on disk.');
        }

        $allowedExtensions = ['csv', 'xls', 'xlsx'];
        $extension = pathinfo($fileEntity->getFileName(), PATHINFO_EXTENSION);
        if (!in_array(strtolower($extension), $allowedExtensions)) {
            abort(400, 'File type not supported for preview.');
        }

        $filePath = Storage::disk('public')->path($fileEntity->getFilePath());

        try {
            $dataArray = Excel::toArray(new DataImport, $filePath);
            $sheetData = $dataArray[0] ?? [];
            return response()->json([
                'success' => true,
                'data' => $sheetData,
                'total_rows' => count($sheetData)
            ]);
        } catch (\Exception $e) {
            abort(500, 'Error parsing file: ' . $e->getMessage());
        }
    }
}
