<?php

declare(strict_types=1);

namespace App\Domain\Interfaces\DocumentTypes;

use App\Domain\Entities\DocumentTypes\DocumentType;

interface DocumentTypeRepositoryInterface
{
    public function index(): array;

    public function show(int $id): DocumentType;
}
