<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\TaxType;

use App\Domain\Interfaces\TaxType\TaxTypeRepositoryInterfaceAction;
use App\Models\TaxType as EloquentTaxType;

class EloquentTaxTypeRepositoryAction implements TaxTypeRepositoryInterfaceAction
{
    public function changeStatus(int $id, bool $status): bool
    {
        $eloquentModel = EloquentTaxType::findOrFail($id);
        $eloquentModel->is_active = $status;

        return $eloquentModel->save();
    }
}
