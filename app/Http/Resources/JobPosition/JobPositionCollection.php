<?php

namespace App\Http\Resources\JobPosition;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class JobPositionCollection extends ResourceCollection
{
    public static $wrap = 'job_positions';

    public function toArray(Request $request): array
    {
        return $this->collection->map(function ($jobPosition) {
            return [
                'id' => $jobPosition->getId(),
                'company_id' => $jobPosition->getCompanyId(),
                'department_id' => $jobPosition->getDepartmentId(),
                'name' => $jobPosition->getName(),
                'code' => $jobPosition->getCode(),
                'description' => $jobPosition->getDescription(),
                'is_active' => $jobPosition->isActive(),
            ];
        })->toArray();
    }
}
