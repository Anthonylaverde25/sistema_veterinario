<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Family;

use App\Domain\Interfaces\Family\FamilyRepositoryInterfaceAction;
use App\Models\Family as EloquentFamily;

class EloquentFamilyRepositoryAction implements FamilyRepositoryInterfaceAction
{
    public function changeStatus(int $id, bool $status): bool
    {
        $family = EloquentFamily::findOrFail($id);
        $family->is_active = $status;

        return $family->save();
    }
}
