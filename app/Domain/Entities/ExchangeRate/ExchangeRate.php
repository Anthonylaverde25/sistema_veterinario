<?php

namespace App\Domain\Entities\ExchangeRate;

class ExchangeRate
{
    private function __construct(
        private readonly ?int $id,
        private readonly int $company_id,
        private readonly int $currency_id,
        private readonly float $rate,
        private readonly \DateTime $date,
        private readonly ?\DateTime $created_at = null,
        private readonly ?\DateTime $updated_at = null
    ) {
    }

    public static function fromPrimitives(
        ?int $id,
        int $company_id,
        int $currency_id,
        float $rate,
        string $date,
        ?string $created_at = null,
        ?string $updated_at = null
    ): self {
        return new self(
            id: $id,
            company_id: $company_id,
            currency_id: $currency_id,
            rate: $rate,
            date: new \DateTime($date),
            created_at: $created_at ? new \DateTime($created_at) : null,
            updated_at: $updated_at ? new \DateTime($updated_at) : null
        );
    }

    public function toPrimitives(): array
    {
        return [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'currency_id' => $this->currency_id,
            'rate' => $this->rate,
            'date' => $this->date->format('Y-m-d'),
            'created_at' => $this->created_at?->format('Y-m-d H:i:s'),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i:s'),
        ];
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCompanyId(): int
    {
        return $this->company_id;
    }

    public function getCurrencyId(): int
    {
        return $this->currency_id;
    }

    public function getRate(): float
    {
        return $this->rate;
    }

    public function getDate(): string
    {
        return $this->date->format('Y-m-d');
    }
}
