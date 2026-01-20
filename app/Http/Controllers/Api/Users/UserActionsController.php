<?php

namespace App\Http\Controllers\Api\Users;

use App\Application\Users\UseCases\service\UserActionsService;
use App\Http\Controllers\Controller;
use App\Http\Resources\Users\UserResource;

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
}
