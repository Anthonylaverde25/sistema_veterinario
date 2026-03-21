<?php

namespace App\Infrastructure\Persistence\Mappers\Payment;

use App\Domain\Entities\Payment\DocumentPayment as DocumentPaymentEntity;
use App\Models\DocumentPayment as DocumentPaymentModel;

class DocumentPaymentMapper
{
    /**
     * Map an Eloquent model to a Domain entity.
     */
    public static function toDomain(DocumentPaymentModel $model): DocumentPaymentEntity
    {
        $date = $model->payment_date;
        $formattedDate = $date instanceof \DateTimeInterface ? $date->format('Y-m-d') : (string) $date;

        $createdAt = $model->created_at;
        $formattedCreatedAt = $createdAt instanceof \DateTimeInterface ? $createdAt->format('Y-m-d H:i:s') : (string) $createdAt;

        return DocumentPaymentEntity::fromPrimitives([
            'id' => $model->id,
            'document_id' => $model->document_id,
            'company_id' => $model->company_id,
            'amount' => (float) $model->amount,
            'payment_date' => $formattedDate,
            'payment_method_id' => $model->payment_method_id,
            'reference' => $model->reference,
            'notes' => $model->notes,
            'created_by' => $model->created_by,
            'created_at' => $formattedCreatedAt,
        ]);
    }

    /**
     * Map a Domain entity to an array for Eloquent.
     */
    public static function toPersistence(DocumentPaymentEntity $entity): array
    {
        return array_filter($entity->toPrimitives(), fn ($value) => ! is_null($value));
    }
}
