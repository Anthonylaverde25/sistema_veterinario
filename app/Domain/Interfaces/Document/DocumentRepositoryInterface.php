<?php

namespace App\Domain\Interfaces\Document;

use App\Domain\Entities\Document\Document;

interface DocumentRepositoryInterface
{
    public function index(array $filters = []): array;

    public function accounting(array $filters = []): array;

    public function show(int $id): Document;

    public function create(Document $document): Document;

    public function update(Document $document): Document;

    public function delete(int $id): bool;

    public function hasChildren(int $id): bool;

    public function addLink(int $parentId, int $childId, string $relationType = 'conversion', ?array $meta = null): void;

    public function duplicate(Document $document): Document;
}
