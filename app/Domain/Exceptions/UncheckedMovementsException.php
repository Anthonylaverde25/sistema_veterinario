<?php

namespace App\Domain\Exceptions;

class UncheckedMovementsException extends \DomainException
{
    public function __construct(string $message = 'No se puede cerrar la sesión de caja porque existen movimientos sin verificar.')
    {
        parent::__construct($message);
    }
}
