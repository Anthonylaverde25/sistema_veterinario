<?php

namespace App\Domain\Interfaces\TaxType;

interface TaxTypeRepositoryInterfaceAction
{
    public function changeStatus(int $id, bool $status): bool;
}
