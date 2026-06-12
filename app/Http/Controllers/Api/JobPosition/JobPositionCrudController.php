<?php

namespace App\Http\Controllers\Api\JobPosition;

use App\Application\JobPosition\UseCases\IndexJobPositionsUseCase;
use App\Http\Controllers\Controller;
use App\Http\Resources\JobPosition\JobPositionCollection;
use Illuminate\Http\Request;

class JobPositionCrudController extends Controller
{
    public function __construct(
        private readonly IndexJobPositionsUseCase $indexUseCase
    ) {}

    public function index(Request $request)
    {
        $departmentId = $request->query('department_id') ? (int) $request->query('department_id') : null;
        $jobPositions = $this->indexUseCase->execute($departmentId);

        return new JobPositionCollection($jobPositions);
    }
}
