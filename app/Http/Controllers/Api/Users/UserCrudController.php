<?php

namespace App\Http\Controllers\Api\Users;

use App\Application\Users\UseCases\CRUD\CreateUserUseCase;
use App\Application\Users\UseCases\CRUD\DeleteUserUseCase;
use App\Application\Users\UseCases\CRUD\GetUserUseCase;
use App\Application\Users\UseCases\CRUD\ListUsersUseCase;
use App\Application\Users\UseCases\CRUD\UpdateUserUseCase;
use App\Http\Controllers\Controller;
use App\Http\Requests\Users\StoreUserRequest;
use App\Http\Requests\Users\UpdateUserRequest;
use App\Http\Resources\Users\UserResource;
use App\Http\Resources\Users\UserCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserCrudController extends Controller
{
    public function __construct(
        private readonly ListUsersUseCase $listUsersUseCase,
        private readonly GetUserUseCase $getUserUseCase,
        private readonly CreateUserUseCase $createUserUseCase,
        private readonly UpdateUserUseCase $updateUserUseCase,
        private readonly DeleteUserUseCase $deleteUserUseCase,
    ) {}

    public function index(Request $request): UserCollection
    {
        $perPage = (int) $request->get('per_page', 15);
        $users = $this->listUsersUseCase->execute($perPage);
        
        return new UserCollection($users);
    }

    public function store(StoreUserRequest $request): JsonResponse
    {
        $user = $this->createUserUseCase->execute($request->validated());
        
        return (new UserResource($user))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $id): UserResource
    {
        $user = $this->getUserUseCase->execute($id);
        
        return new UserResource($user);
    }

    public function update(UpdateUserRequest $request, int $id): UserResource
    {
        $user = $this->updateUserUseCase->execute($id, $request->validated());
        
        return new UserResource($user);
    }

    public function destroy(int $id): JsonResponse
    {
        $this->deleteUserUseCase->execute($id);
        
        return response()->json([
            'message' => 'User deleted successfully'
        ], 200);
    }
}
