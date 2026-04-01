<?php

namespace App\Application\UseCases\Pos;

use App\Models\Item;
use Illuminate\Support\Collection;

class GetPosCatalogUseCase
{
    public function execute(int $companyId): Collection
    {
        return Item::query()
            ->where('company_id', $companyId)
            ->where('type', 'physical')
            ->where('is_active', true)
            ->with(['category', 'unit', 'taxes', 'inventory'])
            ->get();
    }
}
