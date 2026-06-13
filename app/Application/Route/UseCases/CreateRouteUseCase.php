<?php

declare(strict_types=1);

namespace App\Application\Route\UseCases;

use App\Domain\Entities\Route\DTOs\CreateRouteData;
use App\Domain\Entities\Route\Route;
use App\Domain\Interfaces\Routes\RouteRepositoryInterface;
use App\Models\Company;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateRouteUseCase
{
    public function __construct(
        private readonly RouteRepositoryInterface $repository,
        private readonly AssignDocumentsToRouteUseCase $assignDocumentsUseCase
    ) {}

    public function execute(CreateRouteData $data): Route
    {
        return DB::transaction(function () use ($data) {
            $company = Company::findOrFail($data->companyId);
            $employee = Employee::findOrFail($data->employeeId);

            $companySlug = Str::slug($company->name);
            $dateStr = now()->format('Ymd');
            $employeeSlug = Str::slug($employee->first_name);

            $code = sprintf('%s-%s-%s', $companySlug, $dateStr, $employeeSlug);

            // Ensure uniqueness of the code
            $baseCode = $code;
            $counter = 1;
            while (\App\Models\Route::where('code', $code)->exists()) {
                $code = sprintf('%s-%d', $baseCode, $counter);
                $counter++;
            }

            $routeDto = new CreateRouteData(
                companyId: $data->companyId,
                employeeId: $data->employeeId,
                notes: $data->notes,
                documentIds: $data->documentIds,
                code: $code,
                createdBy: $data->createdBy,
                status: \App\Enums\RouteStatus::SCHEDULED->value
            );

            $routeEntity = Route::create($routeDto);
            $savedRoute = $this->repository->store($routeEntity);

            if (! empty($routeDto->documentIds)) {
                /** @var int $id */
                $id = $savedRoute->getId();
                $savedRoute = $this->assignDocumentsUseCase->execute($id, $routeDto->documentIds);
            }

            return $savedRoute;
        });
    }
}
