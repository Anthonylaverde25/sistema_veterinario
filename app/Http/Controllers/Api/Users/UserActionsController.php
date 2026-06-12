<?php

namespace App\Http\Controllers\Api\Users;

use App\Application\Users\UseCases\service\UserActionsService;
use App\Http\Controllers\Controller;
use App\Http\Resources\Users\UserResource;
use Illuminate\Http\Request;

class UserActionsController extends Controller
{
    public function __construct(
        private readonly UserActionsService $service,
    ) {}

    public function activate(int $id): UserResource
    {
        $user = $this->service->activate($id);

        return new UserResource($user);
    }

    public function deactivate(int $id): UserResource
    {
        $user = $this->service->deactivate($id);

        return new UserResource($user);
    }

    public function associateEmployees(Request $request, int $id): UserResource
    {
        $request->validate([
            'employee_ids' => 'required|array',
            'employee_ids.*' => 'integer|exists:employees,id',
        ]);

        $user = $this->service->associateEmployees($id, $request->input('employee_ids'));

        return new UserResource($user);
    }
}
