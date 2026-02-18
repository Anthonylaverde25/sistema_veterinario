<?php
namespace App\Application\Unit\UseCases;
use App\Domain\Entities\Unit\Unit;
use App\Domain\Interfaces\Unit\UnitRepositoryInterface;
class GetUnitByIdUseCase
{
    public function __construct(private UnitRepositoryInterface $repository)
    {
    }
    public function execute(int $id): ?Unit
    {
        return $this->repository->show($id);
    }
}
