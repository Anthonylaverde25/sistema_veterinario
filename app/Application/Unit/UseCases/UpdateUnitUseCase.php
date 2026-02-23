<?php
namespace App\Application\Unit\UseCases;
use App\Domain\Entities\Unit\DTOs\UpdateUnitData;
use App\Domain\Entities\Unit\Unit;
use App\Domain\Interfaces\Unit\UnitRepositoryInterface;
class UpdateUnitUseCase
{
    public function __construct(private UnitRepositoryInterface $repository)
    {
    }
    public function execute(int $id, UpdateUnitData $data): Unit
    {
        $entity = $this->repository->show($id);

        if (!$entity) {
            throw new \Exception("Unit not found");
        }

        $updatedEntity = $entity->updateFrom($data);
        return $this->repository->update($updatedEntity);
    }
}
