<?php
namespace App\Domain\Entities\Roles\DTOs;

final readonly class UpdateRoleData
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


    // VALIDACION PENDIENE, ES NECESARIO SABER SI SOLO ACTUALIZAREMOS CON PUT O PATCH
    // private function validate(): void
    // {
    //     if ($this->name != null && empty($this->name)) {
    //         throw new \InvalidArgumentException('Name is required');
    //     }

    //     if ($this->code != null && empty($this->code)) {
    //         throw new \InvalidArgumentException('Code is required');
    //     }


    // }
}