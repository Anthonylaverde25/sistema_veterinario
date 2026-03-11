<?php

namespace App\Domain\Interfaces\Partner;

use App\Domain\Entities\Partner\DTOs\CreatePartnerData;
use App\Domain\Entities\Partner\DTOs\UpdatePartnerData;
use App\Domain\Entities\Partner\Partner;
use Illuminate\Support\Collection;

interface PartnerRepositoryInterface
{
    public function index(?string $type = null, ?string $search = null): Collection;
    public function suppliers(): Collection;
    public function show(int $id): ?Partner;
    public function create(Partner $entity): Partner;
    public function update(Partner $entity): Partner;
    public function delete(int $id): bool;
}
