<?php

declare(strict_types=1);

namespace App\Application\Route\UseCases;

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

    public function execute(array $data): Route
    {
        return DB::transaction(function () use ($data) {
            $company = Company::findOrFail($data['company_id']);
            $employee = Employee::findOrFail($data['employee_id']);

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

            $data['code'] = $code;
            $data['status'] = \App\Enums\RouteStatus::SCHEDULED->value;

            $routeEntity = $this->repository->store($data);

            if (! empty($data['document_ids'])) {
                $routeEntity = $this->assignDocumentsUseCase->execute($routeEntity->getId(), $data['document_ids']);
            }

            return $routeEntity;
        });
    }
}
