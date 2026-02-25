<?php

namespace App\Application\FileType\UseCases;

use App\Domain\Entities\FileType\CreateFileTypeData;
use App\Domain\Entities\FileType\FileType;
use App\Domain\Interfaces\FileType\FileTypeRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class CreateFileTypeUseCase
{
    public function __construct(
        private readonly FileTypeRepositoryInterface $repository
    ) {
    }

    public function execute(CreateFileTypeData $data): FileType
    {
        $companyId = Auth::user()->active_company_id;

        $entity = new FileType(
            id: null,
            companyId: $companyId,
            name: $data->name,
            description: $data->description,
            isActive: $data->isActive
        );

        return $this->repository->create($entity);
    }
}
