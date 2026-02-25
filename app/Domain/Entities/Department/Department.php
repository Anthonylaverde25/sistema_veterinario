<?php

namespace App\Domain\Entities\Department;

use App\Domain\Entities\Users\User;

class Department
{
    /** @var self[] */
    private array $children = [];

    public function __construct(
        private readonly ?int $id = null,
        private readonly int $companyId,
        private readonly string $name,
        private readonly ?string $code = null,
        private readonly ?string $description = null,
        private readonly ?int $managerId = null,
        private readonly ?int $parentId = null,
        private readonly bool $isActive = true,
        private readonly ?User $manager = null,
        private readonly ?Department $parent = null,
        private readonly ?array $userIds = null,
        private readonly ?array $users = null,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCompanyId(): int
    {
        return $this->companyId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getManagerId(): ?int
    {
        return $this->managerId;
    }

    public function getParentId(): ?int
    {
        return $this->parentId;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function getManager(): ?User
    {
        return $this->manager;
    }

    public function getParent(): ?Department
    {
        return $this->parent;
    }

    public function getUserIds(): ?array
    {
        return $this->userIds;
    }

    public function getUsers(): ?array
    {
        return $this->users;
    }

    /**
     * @return self[]
     */
    public function getChildren(): array
    {
        return $this->children;
    }

    /**
     * @param self[] $children
     */
    public function setChildren(array $children): void
    {
        $this->children = $children;
    }

    public function toPrimitives(): array
    {
        return [
            'id' => $this->id,
            'company_id' => $this->companyId,
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description,
            'manager_id' => $this->managerId,
            'parent_id' => $this->parentId,
            'is_active' => $this->isActive,
        ];
    }
}
