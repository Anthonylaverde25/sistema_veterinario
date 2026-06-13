<?php

declare(strict_types=1);

namespace App\Domain\Entities\Route;

use App\Domain\Entities\Route\DTOs\CreateRouteData;
use App\Domain\Entities\Route\DTOs\UpdateRouteData;
use App\Enums\RouteStatus;
use App\Models\Route as EloquentRoute;

final class Route
{
    private function __construct(
        private readonly ?int $id,
        private readonly int $companyId,
        private readonly string $code,
        private readonly RouteStatus $status,
        private readonly ?int $employeeId,
        private readonly ?string $notes,
        private readonly int $createdBy,
        private readonly ?int $updatedBy,
        private readonly ?string $createdAt,
        private readonly ?string $updatedAt
    ) {
        $this->validate();
    }

    public static function create(CreateRouteData $data): self
    {
        return new self(
            id: null,
            companyId: $data->companyId,
            code: $data->code ?? '',
            status: RouteStatus::from($data->status ?? RouteStatus::SCHEDULED->value),
            employeeId: $data->employeeId,
            notes: $data->notes,
            createdBy: $data->createdBy ?? 0,
            updatedBy: null,
            createdAt: null,
            updatedAt: null
        );
    }

    public function updateFromData(UpdateRouteData $data): self
    {
        return new self(
            id: $this->id,
            companyId: $this->companyId,
            code: $this->code,
            status: $this->status,
            employeeId: $data->employeeId ?? $this->employeeId,
            notes: $data->notes ?? $this->notes,
            createdBy: $this->createdBy,
            updatedBy: $data->updatedBy,
            createdAt: $this->createdAt,
            updatedAt: $this->updatedAt
        );
    }

    public static function fromPrimitives(EloquentRoute $route): self
    {
        return new self(
            id: $route->id,
            companyId: (int) $route->company_id,
            code: $route->code,
            status: $route->status,
            employeeId: $route->employee_id ? (int) $route->employee_id : null,
            notes: $route->notes,
            createdBy: (int) $route->created_by,
            updatedBy: $route->updated_by ? (int) $route->updated_by : null,
            createdAt: $route->created_at ? $route->created_at->toIso8601String() : null,
            updatedAt: $route->updated_at ? $route->updated_at->toIso8601String() : null
        );
    }

    public function toPrimitives(): array
    {
        return [
            'id' => $this->id,
            'company_id' => $this->companyId,
            'code' => $this->code,
            'status' => $this->status->value,
            'employee_id' => $this->employeeId,
            'notes' => $this->notes,
            'created_by' => $this->createdBy,
            'updated_by' => $this->updatedBy,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCompanyId(): int
    {
        return $this->companyId;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getStatus(): RouteStatus
    {
        return $this->status;
    }

    public function getEmployeeId(): ?int
    {
        return $this->employeeId;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function getCreatedBy(): int
    {
        return $this->createdBy;
    }

    public function getUpdatedBy(): ?int
    {
        return $this->updatedBy;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updatedAt;
    }

    private function validate(): void
    {
        if (empty($this->code)) {
            throw new \InvalidArgumentException('Route code is required');
        }
    }
}
