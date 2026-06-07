<?php

namespace App\Domain\Exceptions;

use Exception;

class InsufficientStockException extends Exception
{
    public function __construct(
        private readonly array $conflicts,
        string $message = 'Stock insuficiente en el almacén de origen.'
    ) {
        parent::__construct($message);
    }

    public function getConflicts(): array
    {
        return $this->conflicts;
    }
}
