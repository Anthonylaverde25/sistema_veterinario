<?php

namespace App\Http\Controllers\Api\Employee;

use App\Application\Employee\Services\EmployeeService;
use App\Domain\Entities\Employee\DTOs\CreateEmployeeData;
use App\Domain\Entities\Employee\DTOs\UpdateEmployeeData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Employee\StoreEmployeeRequest;
use App\Http\Requests\Employee\UpdateEmployeeRequest;
use App\Http\Resources\Employee\EmployeeCollection;
use App\Http\Resources\Employee\EmployeeResource;
use App\Services\GeoService\GetCoordinateService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeCrudController extends Controller
{
    public function __construct(
        private readonly EmployeeService $service
    ) {}

    public function index(Request $request)
    {
        $employees = $this->service->index($request->query('q'));

        return new EmployeeCollection($employees);
    }

    public function store(StoreEmployeeRequest $request)
    {
        $data = CreateEmployeeData::fromRequest($request->validated());
        $employee = $this->service->create($data);

        DB::transaction(function () use ($employee) {
            GetCoordinateService::getCoordinates($employee->getAddresses());
        });

        return (new EmployeeResource($employee))
            ->response()
            ->setStatusCode(201);
    }

    public function show($id)
    {
        $employee = $this->service->show($id);

        if (! $employee) {
            return response()->json(['message' => 'Employee not found'], 404);
        }

        return new EmployeeResource($employee);
    }

    public function update(UpdateEmployeeRequest $request, $id)
    {
        $data = UpdateEmployeeData::fromRequest($request->validated());
        $employee = $this->service->update($id, $data);

        DB::transaction(function () use ($employee) {
            GetCoordinateService::getCoordinates($employee->getAddresses());
        });

        return new EmployeeResource($employee);
    }

    public function destroy($id)
    {
        $deleted = $this->service->delete($id);

        if (! $deleted) {
            return response()->json(['message' => 'Employee not found or could not be deleted'], 404);
        }

        return response()->json(['message' => 'Employee deleted successfully']);
    }
}
