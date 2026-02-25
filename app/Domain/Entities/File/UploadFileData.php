<?php

namespace App\Domain\Entities\File;

use Illuminate\Http\UploadedFile;

class UploadFileData
{
    public function __construct(
        public readonly string $fileableType,
        public readonly int $fileableId,
        public readonly UploadedFile $file,
        public readonly ?int $fileTypeId = null
    ) {
    }
}
