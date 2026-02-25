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
}
