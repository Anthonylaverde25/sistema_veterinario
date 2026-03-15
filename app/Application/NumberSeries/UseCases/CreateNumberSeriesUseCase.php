<?php

declare(strict_types=1);

namespace App\Application\NumberSeries\UseCases;

use App\Domain\Entities\NumberSeries\DTOs\CreateNumberSeriesData;
use App\Domain\Entities\NumberSeries\NumberSeries;
use App\Domain\Interfaces\NumberSeries\NumberSeriesRepositoryInterface;

final class CreateNumberSeriesUseCase
{
    public function __construct(
        private readonly NumberSeriesRepositoryInterface $repository
    ) {}

    public function __invoke(CreateNumberSeriesData $data): NumberSeries
    {
        $numberSeries = NumberSeries::create($data);

        return $this->repository->create($numberSeries);
    }
}
