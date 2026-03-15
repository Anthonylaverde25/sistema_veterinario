<?php

namespace App\Http\Resources\Roles;

use App\Domain\Entities\Roles\Role;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoleCreateResource extends JsonResource
{
    public function __construct(Role $resource)
    {
        parent::__construct($resource);
    }

    public static $wrap = 'role';

    public function toArray(Request $request): array
    {
        $role = $this->resource;

        return [
            'id' => $role->getId(),
            'name' => $role->getName(),
            'code' => $role->getCode(),
            'description' => $role->getDescription(),
            'active' => $role->isActive(),
        ];
    }

    public function with(Request $request): array
    {
        return [
            'message' => 'Role created successfully',
        ];
    }
}
