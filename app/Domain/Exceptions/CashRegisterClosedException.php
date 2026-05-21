<?php

namespace App\Domain\Exceptions;

class CashRegisterClosedException extends \DomainException
{
    public function __construct(string $message = 'No existe una sesión de caja registradora abierta para este usuario. Debe abrir una caja para poder registrar pagos.')
    {
        parent::__construct($message);
    }
}
