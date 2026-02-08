<?php
namespace App\Enums;


enum TaxOperation: string
{
    case ADD = 'add';
    case SUBTRACT = 'subtract';

    public function label(): string
    {
        return match ($this) {
            self::ADD => 'Sumar al total',
            self::SUBTRACT => 'Restar al total',
        };
    }

}