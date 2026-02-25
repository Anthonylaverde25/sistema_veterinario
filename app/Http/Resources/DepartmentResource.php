<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DepartmentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var \App\Domain\Entities\Department\Department $this->resource */
        $department = $this->resource;

        return [
            'id' => $department->getId(),
            'company_id' => $department->getCompanyId(),
            'name' => $department->getName(),
            'code' => $department->getCode(),
            'description' => $department->getDescription(),
            'manager_id' => $department->getManagerId(),
            'parent_id' => $department->getParentId(),
            'is_active' => $department->isActive(),
            'user_ids' => $department->getUserIds(),
            'users' => $department->getUsers() ? array_map(function ($user) {
                return [
                    'id' => $user->getId(),
                    'name' => $user->getName(),
                    'last_name' => $user->getLastName(),
                    'email' => $user->getEmail(),
                    'role_id' => $user->getRoleId(),
                ];
            }, $department->getUsers()) : null,
            'manager' => $department->getManager() ? [
                'id' => $department->getManager()->getId(),
                'name' => $department->getManager()->getName(),
                'last_name' => $department->getManager()->getLastName(),
                'email' => $department->getManager()->getEmail(),
            ] : null,
            'children' => DepartmentResource::collection($department->getChildren()),
        ];
    }
}
