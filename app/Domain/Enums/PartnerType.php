<?php

namespace App\Domain\Enums;

enum PartnerType: string
{
    case PERSON = 'person';
    case COMPANY = 'company';
    case PUBLIC_ORGANIZATION = 'public_organization';

    public function label(): string
    {
        return match ($this) {
            self::PERSON => 'Person',
            self::COMPANY => 'Company',
            self::PUBLIC_ORGANIZATION => 'Public Organization',
        };
    }
}
