<?php

declare(strict_types=1);

namespace App\Application\Auth\UseCases;

use App\Domain\Entities\Users\User;
use App\Domain\Interfaces\Users\UserRepositoryInterface;
use Illuminate\Http\Request;

final class GetMeUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository
    ) {}

    public function execute(Request $request): User
    {
        $userId = (int) $request->user()->id;

        return $this->userRepository->show($userId);
    }
}
