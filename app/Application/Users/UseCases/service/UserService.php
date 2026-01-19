<?php
declare(strict_types=1);
namespace App\Application\Users\UseCases\service;

use App\Application\Users\UseCases\CRUD\CreateUserUseCase;
use App\Application\Users\UseCases\CRUD\DeleteUserUseCase;
use App\Application\Users\UseCases\CRUD\GetUserUseCase;
use App\Application\Users\UseCases\CRUD\ListUsersUseCase;
use App\Application\Users\UseCases\CRUD\UpdateUserUseCase;

final class UserService
{
  public function __construct(
    private readonly CreateUserUseCase $createUserUseCase,
    private readonly GetUserUseCase $getUserUseCase,
    private readonly UpdateUserUseCase $updateUserUseCase,
    private readonly DeleteUserUseCase $deleteUserUseCase,
    private readonly ListUsersUseCase $listUsersUseCase,

  ){}


  public function listUsers(int $perPage = 15)
  {
    return $this->listUsersUseCase->execute($perPage);
  }

  public function createUser(array $data)
  {
    return $this->createUserUseCase->execute($data);
  }

  public function getUser(int $id)
  {
    return $this->getUserUseCase->execute($id);
  }

  public function updateUser(int $id, array $data)
  {
    return $this->updateUserUseCase->execute($id, $data);
  }

  public function deleteUser(int $id)
  {
    return $this->deleteUserUseCase->execute($id);
  }
}