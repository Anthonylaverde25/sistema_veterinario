<?php

namespace App\Infrastructure\Persistence\Eloquent\Repositories\Department;

use App\Domain\Entities\Department\Department;
use App\Models\Department as EloquentDepartment;

class DepartmentMapper
{
    public static function toDomain(EloquentDepartment $model): Department
    {
        $children = [];
        if ($model->relationLoaded('children') && $model->children) {
            $children = $model->children->map(fn ($child) => self::toDomain($child))->all();
        }

        $department = new Department(
            id: $model->id,
            companyId: $model->company_id,
            name: $model->name,
            code: $model->code,
            description: $model->description,
            managerId: $model->manager_id,
            parentId: $model->parent_id,
            isActive: $model->is_active,
            manager: $model->relationLoaded('manager') && $model->manager ? clone $model->manager->toEntity() : null,
            parent: $model->relationLoaded('parent') && $model->parent ? clone self::toDomain($model->parent) : null,
            userIds: $model->relationLoaded('users') ? $model->users->pluck('id')->toArray() : null,
            users: $model->relationLoaded('users') ? $model->users->map(fn ($user) => \App\Domain\Entities\Users\User::fromPrimitives($user))->all() : null
        );

        $department->setChildren($children);

        return $department;
    }
}
