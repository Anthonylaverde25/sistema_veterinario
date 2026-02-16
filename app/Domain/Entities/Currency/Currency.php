<?php

namespace App\Domain\Entities\Currency;

class Currency
{
    private function __construct(
        private readonly ?int $id,
        private readonly string $code,
        private readonly string $name,
        private readonly string $symbol,
        private readonly int $precision,
        private readonly bool $active,
        private readonly ?\DateTime $created_at = null,
        private readonly ?\DateTime $updated_at = null
    ) {
    }

    public static function fromPrimitives(
        ?int $id,
        string $code,
        string $name,
        string $symbol,
        int $precision,
        bool $active,
        ?string $created_at = null,
        ?string $updated_at = null
    ): self {
        return new self(
            id: $id,
            code: $code,
            name: $name,
            symbol: $symbol,
            precision: $precision,
            active: $active,
            created_at: $created_at ? new \DateTime($created_at) : null,
            updated_at: $updated_at ? new \DateTime($updated_at) : null
        );
    }

    public function toPrimitives(): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'name' => $this->name,
            'symbol' => $this->symbol,
            'precision' => $this->precision,
            'active' => $this->active,
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getSymbol(): string
    {
        return $this->symbol;
    }

    public function getPrecision(): int
    {
        return $this->precision;
    }

    public function isActive(): bool
    {
        return $this->active;
    }

    public function getCreatedAt(): ?string
    {
        return $this->created_at?->format('Y-m-d H:i:s');
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updated_at?->format('Y-m-d H:i:s');
    }
}
