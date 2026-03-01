<?php

namespace App\Application\NumberSeries\Services;

use App\Application\NumberSeries\UseCases\IndexNumberSeriesUseCase;
use App\Application\NumberSeries\UseCases\ShowNumberSeriesUseCase;
use App\Application\NumberSeries\UseCases\CreateNumberSeriesUseCase;
use App\Application\NumberSeries\UseCases\UpdateNumberSeriesUseCase;
use App\Application\NumberSeries\UseCases\DeleteNumberSeriesUseCase;
use App\Domain\Entities\NumberSeries\DTOs\CreateNumberSeriesData;
use App\Domain\Entities\NumberSeries\DTOs\UpdateNumberSeriesData;

class NumberSeriesService
{
    public function __construct(
        public readonly IndexNumberSeriesUseCase $indexNumberSeriesUseCase,
        public readonly ShowNumberSeriesUseCase $showNumberSeriesUseCase,
        public readonly CreateNumberSeriesUseCase $createNumberSeriesUseCase,
        public readonly UpdateNumberSeriesUseCase $updateNumberSeriesUseCase,
        public readonly DeleteNumberSeriesUseCase $deleteNumberSeriesUseCase
    ) {
    }

    public function index(?string $documentTypeCode = null): array
    {
        return ($this->indexNumberSeriesUseCase)($documentTypeCode);
    }

    public function show(int $id)
    {
        return ($this->showNumberSeriesUseCase)($id);
    }

    public function create(CreateNumberSeriesData $data)
    {
        return ($this->createNumberSeriesUseCase)($data);
    }

    public function update(int $id, UpdateNumberSeriesData $data)
    {
        return ($this->updateNumberSeriesUseCase)($id, $data);
    }

    public function delete(int $id): bool
    {
        return ($this->deleteNumberSeriesUseCase)($id);
    }
}
