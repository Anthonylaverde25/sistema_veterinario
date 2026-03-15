<?php

namespace App\Domain\Enums;

enum UserStatus: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case CHANGE_PASSWORD = 'change_password';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'Active',
            self::INACTIVE => 'Inactive',
            self::CHANGE_PASSWORD => 'Change Password Required',
        };
    }
}
