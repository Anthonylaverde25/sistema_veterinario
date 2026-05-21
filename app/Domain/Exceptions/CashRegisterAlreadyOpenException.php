<?php

namespace App\Domain\Exceptions;

class CashRegisterAlreadyOpenException extends \DomainException
{
    public function __construct(string $message = 'El usuario ya tiene una sesión de caja activa en esta empresa.')
    {
        parent::__construct($message);
    }
}
