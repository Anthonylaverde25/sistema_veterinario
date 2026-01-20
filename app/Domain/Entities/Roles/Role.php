<?php
declare(strict_types=1);
namespace App\Domain\Entities\Roles;

use App\Domain\Entities\Roles\DTOs\{CreateRoleData, UpdateRoleData};

final class Role
{
    private function __construct(
        private int | null $id,
        private string $name,
        private string $code,
        private string $description,
        private bool $active,

    ) {
    }


    /**
     * Summary of create
     * @param CreateRoleData $data
     * @return Role
     * El propio objeto se encarga de validar los datos al momento de crearlo, momento previo a la persistencia de los datos
     * de esta manera nos aseguramos que nuestra entidad este mapeada correctamente
     */
    public static function create(CreateRoleData $data): self
    {
        return new self(
            id: null,
            name: $data->name,
            code: $data->code,
            description: $data->description,
            active: $data->active,
        );
    }

    /**
     * Summary of update
     * @param UpdateRoleData $data
     * @return Role
     * El propio objeto se encarga de validar los datos al momento de actualizarlos, momento previo a la persistencia de los datos
     * de esta manera nos aseguramos que nuestra entidad este mapeada correctamente
     */

    public static function update(UpdateRoleData $data): self
    {
        return new self(
            id: $data->id,
            name: $data->name,
            code: $data->code,
            description: $data->description,
            active: $data->active,
        );
    }


    /**
     * La idea de este metodo es convertir un array en un objeto de entidad
     * @return Role
     */
    public static function fromPrimitives(
        ?int $id,
        string $name,
        string $code,
        string $description,
        bool $active,
    ): self {
        return new self(
            id: $id,
            name: $name,
            code: $code,
            description: $description,
            active: $active,
        );
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    // Setters
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function setCode(string $code): void
    {
        $this->code = $code;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function setActive(bool $active): void
    {
        $this->active = $active;
    }
}

