<?php
declare(strict_types=1);

namespace App\Application\NumberSeries\UseCases;

use App\Domain\Interfaces\NumberSeries\NumberSeriesRepositoryInterface;
use App\Domain\Entities\NumberSeries\DTOs\UpdateNumberSeriesData;
use App\Domain\Entities\NumberSeries\NumberSeries;

final class UpdateNumberSeriesUseCase
{
    public function __construct(
        private readonly NumberSeriesRepositoryInterface $repository
    ) {
    }

    public function __invoke(int $id, UpdateNumberSeriesData $data): NumberSeries
    {
        $existingSeries = $this->repository->show($id);
        $updatedSeries = $existingSeries->updateFrom($data);
        return $this->repository->update($updatedSeries);
    }
}
