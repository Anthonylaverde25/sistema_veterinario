<?php

namespace App\Models;

use App\Enums\TaxOperation;
use App\Traits\Shareable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaxType extends Model
{
    use Shareable;
    protected $fillable = [
        'company_id',
        'name',
        'code',
        'description',
        'is_active',
        'operation',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'operation' => TaxOperation::class,
        ];
    }

    public static function fromPrimitives(\App\Domain\Entities\TaxType\TaxType $entity): self
    {
        $model = new self();
        $model->fill($entity->toPrimitives());
        return $model;
    }


    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }




}
