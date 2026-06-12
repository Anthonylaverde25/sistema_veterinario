<?php

namespace App\Http\Resources\JobPosition;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JobPositionResource extends JsonResource
{
    public static $wrap = 'job_position';

    public function toArray(Request $request): array
    {
        $jobPosition = $this->resource;

        return [
            'id' => $jobPosition->getId(),
            'company_id' => $jobPosition->getCompanyId(),
            'department_id' => $jobPosition->getDepartmentId(),
            'name' => $jobPosition->getName(),
            'code' => $jobPosition->getCode(),
            'description' => $jobPosition->getDescription(),
            'is_active' => $jobPosition->isActive(),
        ];
    }
}
