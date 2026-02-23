<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class DepartmentCollection extends ResourceCollection
{
    public static $wrap = 'departments';

    public function toArray(Request $request): array
    {
        return $this->collection->map(function ($department) {
            return [
                'id' => $department->getId(),
                'company_id' => $department->getCompanyId(),
                'name' => $department->getName(),
                'code' => $department->getCode(),
                'description' => $department->getDescription(),
                'manager_id' => $department->getManagerId(),
                'parent_id' => $department->getParentId(),
                'is_active' => $department->isActive(),
                'manager' => $department->getManager() ? [
                    'id' => $department->getManager()->getId(),
                    'name' => $department->getManager()->getName(),
                    'last_name' => $department->getManager()->getLastName(),
                    'email' => $department->getManager()->getEmail(),
                ] : null,
                'children' => DepartmentResource::collection($department->getChildren()),
            ];
        })->toArray();
    }
}
