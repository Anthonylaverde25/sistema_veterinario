<?php

declare(strict_types=1);

namespace App\Domain\Entities\Item\ValueObjects;

final class PhysicalProfile
{
    private function __construct(
        private readonly ?string $barcode,
        private readonly ?float $weight,
        private readonly ?float $dimensionLength,
        private readonly ?float $dimensionWidth,
        private readonly ?float $dimensionHeight,
        private readonly ?string $dimensionUnit,
        private readonly ?bool $isInventoriable,
        private readonly ?float $stockMin,
        private readonly ?bool $hasStockAlert,
        private readonly array $providedFields,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            barcode: $data['barcode'] ?? null,
            weight: isset($data['weight']) ? (float) $data['weight'] : null,
            dimensionLength: isset($data['dimension_length']) ? (float) $data['dimension_length'] : null,
            dimensionWidth: isset($data['dimension_width']) ? (float) $data['dimension_width'] : null,
            dimensionHeight: isset($data['dimension_height']) ? (float) $data['dimension_height'] : null,
            dimensionUnit: $data['dimension_unit'] ?? null,
            isInventoriable: array_key_exists('is_inventoriable', $data) ? (bool) $data['is_inventoriable'] : null,
            stockMin: isset($data['stock_min']) ? (float) $data['stock_min'] : null,
            hasStockAlert: array_key_exists('has_stock_alert', $data) ? (bool) $data['has_stock_alert'] : null,
            providedFields: array_keys($data),
        );
    }

    public function toArray(): array
    {
        return [
            'barcode' => $this->barcode,
            'weight' => $this->weight,
            'dimension_length' => $this->dimensionLength,
            'dimension_width' => $this->dimensionWidth,
            'dimension_height' => $this->dimensionHeight,
            'dimension_unit' => $this->dimensionUnit,
            'is_inventoriable' => $this->isInventoriable ?? true,
            'stock_min' => $this->stockMin ?? 0.0,
            'has_stock_alert' => $this->hasStockAlert ?? false,
        ];
    }

    public function toCreatePrimitives(): array
    {
        return $this->toArray();
    }

    public function toUpdatePrimitives(): array
    {
        $map = [
            'barcode' => $this->barcode,
            'weight' => $this->weight,
            'dimension_length' => $this->dimensionLength,
            'dimension_width' => $this->dimensionWidth,
            'dimension_height' => $this->dimensionHeight,
            'dimension_unit' => $this->dimensionUnit,
            'is_inventoriable' => $this->isInventoriable,
            'stock_min' => $this->stockMin,
            'has_stock_alert' => $this->hasStockAlert,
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
