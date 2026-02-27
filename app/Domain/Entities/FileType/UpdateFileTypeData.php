<?php

namespace App\Domain\Entities\FileType;

class UpdateFileTypeData
{
    public function __construct(
        public readonly ?string $name,
        public readonly ?string $description,
        public readonly ?bool $isActive
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'] ?? null,
            description: array_key_exists('description', $data) ? $data['description'] : null,
            isActive: array_key_exists('is_active', $data) ? $data['is_active'] : null
        );
    }
}
