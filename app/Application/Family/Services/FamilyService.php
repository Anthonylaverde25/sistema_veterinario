<?php

namespace App\Application\Family\Services;

use App\Application\Family\UseCases\CreateFamilyUseCase;
use App\Application\Family\UseCases\DeleteFamilyUseCase;
use App\Application\Family\UseCases\GetAllFamiliesUseCase;
use App\Application\Family\UseCases\GetFamilyByIdUseCase;
use App\Application\Family\UseCases\UpdateFamilyUseCase;
use App\Domain\Entities\Family\DTOs\CreateFamilyData;
use App\Domain\Entities\Family\DTOs\UpdateFamilyData;
use App\Domain\Entities\Family\Family;
use Illuminate\Database\Eloquent\Collection;

use App\Application\Family\UseCases\ToggleFamilyStatusUseCase;

class FamilyService
{
    public function __construct(
        private CreateFamilyUseCase $createFamilyUseCase,
        private UpdateFamilyUseCase $updateFamilyUseCase,
        private DeleteFamilyUseCase $deleteFamilyUseCase,
        private GetFamilyByIdUseCase $getFamilyByIdUseCase,
        private GetAllFamiliesUseCase $getAllFamiliesUseCase,
        private ToggleFamilyStatusUseCase $toggleFamilyStatusUseCase,
    ) {
    }

    public function create(CreateFamilyData $data): Family
    {
        return $this->createFamilyUseCase->execute($data);
    }

    public function update(int $id, UpdateFamilyData $data): Family
    {
        return $this->updateFamilyUseCase->execute($id, $data);
    }

    public function delete(int $id): bool
    {
        return $this->deleteFamilyUseCase->execute($id);
    }

    public function show(int $id): ?Family
    {
        return $this->getFamilyByIdUseCase->execute($id);
    }

    public function index(): array
    {
        return $this->getAllFamiliesUseCase->execute();
    }

    public function toggleStatus(int $id): bool
    {
        return $this->toggleFamilyStatusUseCase->execute($id);
    }
}
