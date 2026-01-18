<?php

namespace App\Http\Controllers\Api\Users;

use App\Application\Users\UseCases\Actions\ActivateUserAction;
use App\Application\Users\UseCases\Actions\DeactivateUserAction;
use App\Http\Controllers\Controller;
use App\Http\Resources\Users\UserResource;

class UserActionsController extends Controller
{
    public function __construct(
        private readonly ActivateUserAction $activateUserAction,
        private readonly DeactivateUserAction $deactivateUserAction,
    ) {}

    public function activate(int $id): UserResource
    {
        $user = $this->activateUserAction->execute($id);
        
        return new UserResource($user);
    }

    public function deactivate(int $id): UserResource
    {
        $user = $this->deactivateUserAction->execute($id);
        
        return new UserResource($user);
    }
}
