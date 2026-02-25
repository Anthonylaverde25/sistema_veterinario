<?php

namespace App\Application\FileType\UseCases;

use App\Domain\Entities\FileType\UpdateFileTypeData;
use App\Domain\Entities\FileType\FileType;
use App\Domain\Interfaces\FileType\FileTypeRepositoryInterface;

class UpdateFileTypeUseCase
{
    public function __construct(
        private readonly FileTypeRepositoryInterface $repository
    ) {
    }

    public function execute(int $id, UpdateFileTypeData $data): FileType
    {
        $existing = $this->repository->find($id);

        if (!$existing) {
            throw new \RuntimeException('FileType not found');
        }

        $entity = new FileType(
            id: $existing->getId(),
            companyId: $existing->getCompanyId(),
            name: $data->name ?? $existing->getName(),
            description: $data->description !== null ? $data->description : $existing->getDescription(),
            isActive: $data->isActive !== null ? $data->isActive : $existing->isActive()
        );

        return $this->repository->update($entity);
    }
}
