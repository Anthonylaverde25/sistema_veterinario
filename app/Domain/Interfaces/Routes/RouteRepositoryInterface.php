<?php

declare(strict_types=1);

namespace App\Domain\Interfaces\Routes;

use App\Domain\Entities\Route\Route;

interface RouteRepositoryInterface
{
    public function index(): array;

    public function show(int $id): Route;

    public function store(Route $route): Route;

    public function update(Route $route): Route;

    public function delete(int $id): bool;
}
