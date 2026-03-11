<?php

namespace App\Domain\Enums;

enum PartnerRoleEnum: string
{
    case CLIENT = 'client';
    case PROVIDER = 'provider';
    case PROSPECT = 'prospect';
    
    // Additional legacy roles for mapping purposes
    case CUSTOMER = 'customer';
    case SUPPLIER = 'supplier';
    case VENDOR = 'vendor';
    // client_supplier is handled via multiple roles in DB

    public function label(): string
    {
        return match ($this) {
            self::CLIENT, self::CUSTOMER => 'Cliente',
            self::PROVIDER, self::SUPPLIER, self::VENDOR => 'Proveedor',
            self::PROSPECT => 'Prospecto',
        };
    }
}
