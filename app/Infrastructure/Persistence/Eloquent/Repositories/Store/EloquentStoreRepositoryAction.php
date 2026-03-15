<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Store;

use App\Domain\Interfaces\Stores\StoreRepositoryInterfaceAction;
use App\Models\Store as EloquentStore;

class EloquentStoreRepositoryAction implements StoreRepositoryInterfaceAction
{
    public function changeStatus(int $id, bool $status): bool
    {
        $store = EloquentStore::findOrFail($id);
        $store->is_active = $status;

        return $store->save();
    }
}
