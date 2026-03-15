<?php

namespace App\Domain\Interfaces\DocumentTypes;

interface DocumentTypeRepositoryActionInterface
{
    public function indexByModule(string $module): array;
}
