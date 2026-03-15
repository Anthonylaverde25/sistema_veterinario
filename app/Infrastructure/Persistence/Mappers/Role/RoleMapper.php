<?php

namespace App\Infrastructure\Persistence\Mappers\Role;

use App\Domain\Entities\Roles\Role;
use App\Models\Role as EloquentRole;

class RoleMapper
{
    public static function toDomain(EloquentRole $eloquentRole): Role
    {
        return Role::fromPrimitives(
            $eloquentRole
        );
    }

    public static function toEloquent(Role $role): array
    {
        return [
            'name' => $role->getName(),
            'code' => $role->getCode(),
            'description' => $role->getDescription(),
            'is_active' => $role->isActive(),
        ];
    }
}
