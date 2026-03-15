<?php

namespace App\Infrastructure\Persistence\Eloquent\Traits;

use Illuminate\Database\Eloquent\Model;

trait SyncsEloquentRelations
{
    /**
     * Create related models for a given relation.
     */
    protected function createRelated(Model $model, string $relation, ?array $items): void
    {
        if (empty($items)) {
            return;
        }

        foreach ($items as $item) {
            $item = array_filter($item, fn ($v) => ! is_null($v));
            if (! empty($item)) {
                $model->{$relation}()->create($item);
            }
        }
    }

    /**
     * Syncs a one-to-many relationship (create, update, delete).
     */
    protected function syncOneToMany(Model $model, string $relation, array $items): void
    {
        // Extract IDs from items that have them
        $payloadIds = [];
        foreach ($items as $item) {
            if (isset($item['id']) && $item['id']) {
                $payloadIds[] = $item['id'];
            }
        }

        // 1. Delete items not present in the payload
        // We use the relation to scope the delete to the parent model
        $model->{$relation}()->whereNotIn('id', $payloadIds)->delete();

        // 2. Create or Update items
        foreach ($items as $itemData) {
            $itemData = array_filter($itemData, fn ($v) => ! is_null($v));
            if (empty($itemData)) {
                continue;
            }

            if (isset($itemData['id']) && $itemData['id']) {
                // Update existing
                $model->{$relation}()->where('id', $itemData['id'])->update($itemData);
            } else {
                // Create new
                $model->{$relation}()->create($itemData);
            }
        }
    }
}
