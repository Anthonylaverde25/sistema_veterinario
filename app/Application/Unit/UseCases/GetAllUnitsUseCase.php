<?php
namespace App\Application\Unit\UseCases;
use App\Domain\Interfaces\Unit\UnitRepositoryInterface;
class GetAllUnitsUseCase
{
    public function __construct(private UnitRepositoryInterface $repository)
    {
    }
    public function execute(): array
    {
        return $this->repository->index();
    }
}
