<?php
namespace App\Application\Unit\UseCases;
use App\Domain\Interfaces\Unit\UnitRepositoryInterface;
class DeleteUnitUseCase
{
    public function __construct(private UnitRepositoryInterface $repository)
    {
    }
    public function execute(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
