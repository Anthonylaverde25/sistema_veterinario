<?php

namespace App\Infrastructure\Persistence\Eloquent\Mappers;

use App\Domain\Entities\JobPosition\JobPosition;
use App\Models\JobPosition as EloquentJobPosition;

class JobPositionMapper
{
    public static function toDomain(EloquentJobPosition $model): JobPosition
    {
        return new JobPosition(
            id: $model->id,
            companyId: $model->company_id,
            departmentId: $model->department_id,
            name: $model->name,
            code: $model->code,
            description: $model->description,
            isActive: $model->is_active
        );
    }

    public static function toEloquent(JobPosition $entity): EloquentJobPosition
    {
        $model = new EloquentJobPosition;
        if ($entity->getId()) {
            $model = EloquentJobPosition::find($entity->getId()) ?? $model;
        }

        $model->company_id = $entity->getCompanyId();
        $model->department_id = $entity->getDepartmentId();
        $model->name = $entity->getName();
        $model->code = $entity->getCode();
        $model->description = $entity->getDescription();
        $model->is_active = $entity->isActive();

        return $model;
    }
}
