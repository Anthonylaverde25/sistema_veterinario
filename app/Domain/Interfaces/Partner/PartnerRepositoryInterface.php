<?php

namespace App\Domain\Interfaces\Partner;

use App\Domain\Entities\Partner\DTOs\CreatePartnerData;
use App\Domain\Entities\Partner\DTOs\UpdatePartnerData;
use App\Domain\Entities\Partner\Partner;
use Illuminate\Support\Collection;

interface PartnerRepositoryInterface
{
    public function index(): Collection;
    public function suppliers(): Collection;
    public function show(int $id): ?Partner;
    public function create(CreatePartnerData $data): Partner;
    public function update(int $id, UpdatePartnerData $data): Partner;
    public function delete(int $id): bool;
}
