<?php
declare(strict_types=1);

namespace App\Application\NumberSeries\UseCases;

use App\Domain\Interfaces\NumberSeries\NumberSeriesRepositoryInterface;

final class IndexNumberSeriesUseCase
{
    public function __construct(
        private readonly NumberSeriesRepositoryInterface $repository
    ) {
    }

    public function __invoke(?string $documentTypeCode = null): array
    {
        return $this->repository->index($documentTypeCode);
    }
}
