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
        return $this->repository->update($id, $data);
    }
}
