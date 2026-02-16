<?php

namespace App\Services;

use App\Domain\Interfaces\ExchangeRate\ExchangeRateRepositoryInterface;
use Illuminate\Support\Collection;

class ExchangeRateService
{
    public function __construct(
        private readonly ExchangeRateRepositoryInterface $exchangeRateRepository
    ) {
    }

    public function index(): Collection
    {
        // By default, maybe we should filter by the user's active company?
        // But for a generic index, we might return all or let the controller handle context.
        // Given the requirement is just index, we'll expose the repo method.
        // However, usually index lists data relevant to the context.
        return $this->exchangeRateRepository->index();
    }

    public function getByCompany(int $companyId): Collection
    {
        return $this->exchangeRateRepository->getByCompany($companyId);
    }
}
