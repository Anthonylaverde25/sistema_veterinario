<?php

namespace App\Domain\Interfaces\JobPosition;

use App\Domain\Entities\JobPosition\JobPosition;
use Illuminate\Support\Collection;

interface JobPositionRepositoryInterface
{
    /**
     * @return Collection<int, JobPosition>
     */
    public function index(?int $departmentId = null): Collection;

    public function show(int $id): ?JobPosition;

    public function create(JobPosition $entity): JobPosition;

    public function update(JobPosition $entity): JobPosition;

    public function delete(int $id): bool;
}
