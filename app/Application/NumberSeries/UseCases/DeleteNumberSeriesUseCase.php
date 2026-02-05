<?php
declare(strict_types=1);

namespace App\Application\NumberSeries\UseCases;

use App\Domain\Interfaces\NumberSeries\NumberSeriesRepositoryInterface;

final class DeleteNumberSeriesUseCase
{
    public function __construct(
        private readonly NumberSeriesRepositoryInterface $repository
    ) {
    }

    public function __invoke(int $id): bool
    {
        return $this->repository->delete($id);
    }
}
