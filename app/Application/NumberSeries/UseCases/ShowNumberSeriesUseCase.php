<?php
declare(strict_types=1);

namespace App\Application\NumberSeries\UseCases;

use App\Domain\Interfaces\NumberSeries\NumberSeriesRepositoryInterface;
use App\Domain\Entities\NumberSeries\NumberSeries;

final class ShowNumberSeriesUseCase
{
    public function __construct(
        private readonly NumberSeriesRepositoryInterface $repository
    ) {
    }

    public function __invoke(int $id): NumberSeries
    {
        return $this->repository->show($id);
    }
}
