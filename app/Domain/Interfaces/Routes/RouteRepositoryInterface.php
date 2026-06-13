<?php

declare(strict_types=1);

namespace App\Domain\Interfaces\Routes;

use App\Domain\Entities\Route\Route;

interface RouteRepositoryInterface
{
    public function index(): array;

    public function show(int $id): Route;

    public function store(array $data): Route;

    public function update(int $id, array $data): Route;

    public function delete(int $id): bool;
}
