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
        private readonly ?bool $hasBatches,
        private readonly ?bool $hasSerials,
        private readonly ?float $stockMin,
        private readonly ?bool $hasStockAlert,
        private readonly ?string $procurementType,
        private readonly array $providedFields,
    ) {}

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
            hasBatches: array_key_exists('has_batches', $data) ? (bool) $data['has_batches'] : null,
            hasSerials: array_key_exists('has_serials', $data) ? (bool) $data['has_serials'] : null,
            stockMin: isset($data['stock_min']) ? (float) $data['stock_min'] : null,
            hasStockAlert: array_key_exists('has_stock_alert', $data) ? (bool) $data['has_stock_alert'] : null,
            procurementType: $data['procurement_type'] ?? 'buy',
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
            'has_batches' => $this->hasBatches ?? false,
            'has_serials' => $this->hasSerials ?? false,
            'stock_min' => $this->stockMin ?? 0.0,
            'has_stock_alert' => $this->hasStockAlert ?? false,
            'procurement_type' => $this->procurementType ?? 'buy',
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
            'has_batches' => $this->hasBatches,
            'has_serials' => $this->hasSerials,
            'stock_min' => $this->stockMin,
            'has_stock_alert' => $this->hasStockAlert,
            'procurement_type' => $this->procurementType,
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
