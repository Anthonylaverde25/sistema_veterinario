<?php

namespace App\Application\File\UseCases;

use App\Domain\Interfaces\File\FileRepositoryInterface;
use App\Imports\DataImport;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class PreviewJsonFileUseCase
{
    public function __construct(
        private readonly FileRepositoryInterface $repository
    ) {
    }

    public function execute(int $id): array
    {
        $fileEntity = $this->repository->find($id);

        if (!$fileEntity) {
            throw new \Exception('File record not found.', 404);
        }

        if (!Storage::disk('public')->exists($fileEntity->getFilePath())) {
            throw new \Exception('File not found physically on disk.', 404);
        }

        $allowedExtensions = ['csv', 'xls', 'xlsx'];
        $extension = pathinfo($fileEntity->getFileName(), PATHINFO_EXTENSION);
        if (!in_array(strtolower($extension), $allowedExtensions)) {
            throw new \Exception('File type not supported for preview.', 400);
        }

        $filePath = Storage::disk('public')->path($fileEntity->getFilePath());

        try {
            $dataArray = Excel::toArray(new DataImport, $filePath);
            $sheetData = $dataArray[0] ?? [];
            return [
                'success' => true,
                'data' => $sheetData,
                'total_rows' => count($sheetData)
            ];
        } catch (\Exception $e) {
            throw new \Exception('Error parsing file: ' . $e->getMessage(), 500);
        }
    }
}
