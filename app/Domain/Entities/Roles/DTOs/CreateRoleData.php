<?php
declare(strict_types=1);
namespace App\Domain\Entities\Roles\DTOs;

final readonly class CreateRoleData
{
    public function __construct(
        public string $name,
        public string $code,
        public string $description,
        public bool $active,
    ) {
    }


    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            code: $data['code'],
            description: $data['description'],
            active: $data['active'],
        );
    }


    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'code' => $this->code,
            'description' => $this->description,
            'active' => $this->active,
        ];
    }
}