<?php
namespace App\Application\Unit\UseCases;
use App\Domain\Entities\Unit\DTOs\CreateUnitData;
use App\Domain\Entities\Unit\Unit;
use App\Domain\Interfaces\Unit\UnitRepositoryInterface;
class CreateUnitUseCase
{
    public function __construct(private UnitRepositoryInterface $repository)
    {
    }
    public function execute(CreateUnitData $data): Unit
    {
        $entity = Unit::create($data);
        return $this->repository->create($entity);
    }
}
