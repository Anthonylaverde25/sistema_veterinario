<?php

namespace App\Domain\Entities\File;

class File
{
    public function __construct(
        private readonly ?int $id = null,
        private readonly int $companyId,
        private readonly ?int $fileTypeId,
        private readonly string $fileName,
        private readonly string $filePath,
        private readonly string $mimeType,
        private readonly int $size,
        private readonly ?int $uploadedBy,
        private readonly int $fileableId,
        private readonly string $fileableType,
        private readonly ?array $fileTypeData = null,
        private readonly ?array $uploaderData = null,
        private readonly ?string $createdAt = null
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCompanyId(): int
    {
        return $this->companyId;
    }

    public function getFileTypeId(): ?int
    {
        return $this->fileTypeId;
    }

    public function getFileName(): string
    {
        return $this->fileName;
    }

    public function getFilePath(): string
    {
        return $this->filePath;
    }

    public function getMimeType(): string
    {
        return $this->mimeType;
    }

    public function getSize(): int
    {
        return $this->size;
    }

    public function getUploadedBy(): ?int
    {
        return $this->uploadedBy;
    }

    public function getFileableId(): int
    {
        return $this->fileableId;
    }

    public function getFileableType(): string
    {
        return $this->fileableType;
    }

    public function getFileTypeData(): ?array
    {
        return $this->fileTypeData;
    }

    public function getUploaderData(): ?array
    {
        return $this->uploaderData;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function toPrimitives(): array
    {
        return [
            'id' => $this->id,
            'company_id' => $this->companyId,
            'file_type_id' => $this->fileTypeId,
            'file_name' => $this->fileName,
            'file_path' => $this->filePath,
            'mime_type' => $this->mimeType,
            'size' => $this->size,
            'uploaded_by' => $this->uploadedBy,
            'fileable_id' => $this->fileableId,
            'fileable_type' => $this->fileableType,
            'file_type' => $this->fileTypeData,
            'uploader' => $this->uploaderData,
            'created_at' => $this->createdAt,
        ];
    }
}
