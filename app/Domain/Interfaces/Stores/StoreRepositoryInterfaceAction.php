<?php

namespace App\Domain\Interfaces\Stores;

interface StoreRepositoryInterfaceAction
{
    public function changeStatus(int $id, bool $status): bool;
}
