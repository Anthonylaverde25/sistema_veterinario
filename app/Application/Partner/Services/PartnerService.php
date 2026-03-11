<?php

namespace App\Application\Partner\Services;

use App\Application\Partner\UseCases\CreatePartnerUseCase;
use App\Application\Partner\UseCases\GetPartnersUseCase;
use App\Application\Partner\UseCases\GetPartnerByIdUseCase;
use App\Application\Partner\UseCases\GetSupplierPartnersUseCase;
use App\Application\Partner\UseCases\UpdatePartnerUseCase;
use App\Domain\Entities\Partner\DTOs\CreatePartnerData;
use App\Domain\Entities\Partner\DTOs\UpdatePartnerData;
use App\Domain\Entities\Partner\Partner;
use Illuminate\Support\Collection;

class PartnerService
{
    public function __construct(
        private readonly CreatePartnerUseCase $createPartnerUseCase,
        private readonly UpdatePartnerUseCase $updatePartnerUseCase,
        private readonly GetPartnersUseCase $getPartnersUseCase,
        private readonly GetSupplierPartnersUseCase $getSupplierPartnersUseCase,
        private readonly GetPartnerByIdUseCase $getPartnerByIdUseCase,
        // private readonly DeletePartnerUseCase $deletePartnerUseCase
    ) {
    }

    public function create(CreatePartnerData $data): Partner
    {
        return $this->createPartnerUseCase->execute($data);
    }

    public function update(int $id, UpdatePartnerData $data): Partner
    {
        return $this->updatePartnerUseCase->execute($id, $data);
    }

    public function index(?string $type = null, ?string $search = null): Collection
    {
        return $this->getPartnersUseCase->execute($type, $search);
    }

    public function show(int $id): ?Partner
    {
        return $this->getPartnerByIdUseCase->execute($id);
    }

    public function suppliers(): Collection
    {
        return $this->getSupplierPartnersUseCase->execute();
    }
}
