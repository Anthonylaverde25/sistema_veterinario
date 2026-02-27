<?php

namespace App\Domain\Entities\FileType;

class CreateFileTypeData
{
    public function __construct(
        public readonly string $name,
        public readonly ?string $description,
        public readonly bool $isActive = true
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            description: $data['description'] ?? null,
            isActive: $data['is_active'] ?? true
        );
    }
}
