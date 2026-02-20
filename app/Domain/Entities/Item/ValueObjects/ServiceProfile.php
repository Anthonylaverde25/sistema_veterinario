<?php

declare(strict_types=1);

namespace App\Domain\Entities\Item\ValueObjects;

final class ServiceProfile
{
    private function __construct(
        private readonly ?int $estimatedTime,
        private readonly ?bool $reqScheduling,
        private readonly array $providedFields,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            estimatedTime: isset($data['estimated_time']) ? (int) $data['estimated_time'] : null,
            reqScheduling: array_key_exists('req_scheduling', $data) ? (bool) $data['req_scheduling'] : null,
            providedFields: array_keys($data),
        );
    }

    public function toArray(): array
    {
        return [
            'estimated_time' => $this->estimatedTime,
            'req_scheduling' => $this->reqScheduling ?? false,
        ];
    }

    public function toCreatePrimitives(): array
    {
        return $this->toArray();
    }

    public function toUpdatePrimitives(): array
    {
        $map = [
            'estimated_time' => $this->estimatedTime,
            'req_scheduling' => $this->reqScheduling,
        ];

        $payload = [];
        foreach ($this->providedFields as $field) {
            if (array_key_exists($field, $map)) {
                $payload[$field] = $map[$field];
            }
        }

        return $payload;
    }
}
