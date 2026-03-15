<?php

declare(strict_types=1);

namespace App\Domain\Interfaces\NumberSeries;

use App\Domain\Entities\NumberSeries\NumberSeries;

interface NumberSeriesRepositoryInterface
{
    public function index(?string $documentTypeCode = null): array;

    public function show(int $id): NumberSeries;

    public function create(NumberSeries $numberSeries): NumberSeries;

    public function update(NumberSeries $numberSeries): NumberSeries;

    public function delete(int $id): bool;
}
