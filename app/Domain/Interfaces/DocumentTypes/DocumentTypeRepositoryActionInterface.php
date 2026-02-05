<?php

namespace App\Domain\Interfaces\DocumentTypes;

interface DocumentTypeRepositoryActionInterface
{
    public function indexByCategory(string $category): array;
}