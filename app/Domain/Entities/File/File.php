<?php

declare(strict_types=1);

namespace App\Domain\Entities\File;

final class File
{
    private function __construct(
        private readonly ?int $id,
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

    public static function create(
        int $companyId,
        ?int $fileTypeId,
        string $fileName,
        string $filePath,
        string $mimeType,
        int $size,
        ?int $uploadedBy,
        int $fileableId,
        string $fileableType
    ): self {
        return new self(
            id: null,
            companyId: $companyId,
            fileTypeId: $fileTypeId,
            fileName: $fileName,
            filePath: $filePath,
            mimeType: $mimeType,
            size: $size,
            uploadedBy: $uploadedBy,
            fileableId: $fileableId,
            fileableType: $fileableType
        );
    }

    public static function fromPrimitives(
        ?int $id,
        int $companyId,
        ?int $fileTypeId,
        string $fileName,
        string $filePath,
        string $mimeType,
        int $size,
        ?int $uploadedBy,
        int $fileableId,
        string $fileableType,
        ?array $fileTypeData = null,
        ?array $uploaderData = null,
        ?string $createdAt = null
    ): self {
        return new self(
            id: $id,
            companyId: $companyId,
            fileTypeId: $fileTypeId,
            fileName: $fileName,
            filePath: $filePath,
            mimeType: $mimeType,
            size: $size,
            uploadedBy: $uploadedBy,
            fileableId: $fileableId,
            fileableType: $fileableType,
            fileTypeData: $fileTypeData,
            uploaderData: $uploaderData,
            createdAt: $createdAt
        );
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
            'company_id' => $this->companyId,
            'file_type_id' => $this->fileTypeId,
            'file_name' => $this->fileName,
            'file_path' => $this->filePath,
            'mime_type' => $this->mimeType,
            'size' => $this->size,
            'uploaded_by' => $this->uploadedBy,
            'fileable_id' => $this->fileableId,
            'fileable_type' => $this->fileableType,
        ];
    }

    public function toArray(): array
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
