<?php

namespace App\Domain\Interfaces\Family;

interface FamilyRepositoryInterfaceAction
{
    public function changeStatus(int $id, bool $status): bool;
}
