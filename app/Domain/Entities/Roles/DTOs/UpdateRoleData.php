<?php
namespace App\Domain\Entities\Roles\DTOs;

final readonly class UpdateRoleData
{
    public function __construct(
        public int $id,
        public string $name,
        public string $code,
        public string $description,
        public bool $active,
    ) {
    }


    public static function fromArray(array $data): self
    {
        return new self(
            id: $data['id'],
            name: $data['name'],
            code: $data['code'],
            description: $data['description'],
            active: $data['active'],
        );
    }


    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description,
            'active' => $this->active,
        ];
    }
}