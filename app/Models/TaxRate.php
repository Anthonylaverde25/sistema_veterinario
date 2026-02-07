<?php

namespace App\Models;

use App\Traits\Shareable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TaxRate extends Model
{
    use Shareable;

    protected $fillable = [
        'company_id',
        'tax_type_id',
        'name',
        'percentage',
    ];

    protected function casts(): array
    {
        return [
            'percentage' => 'decimal:2',
        ];
    }

    public static function fromPrimitives(\App\Domain\Entities\TaxRate\TaxRate $entity): self
    {
        $model = new self();
        $model->fill($entity->toPrimitives());
        return $model;
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function taxType(): BelongsTo
    {
        return $this->belongsTo(TaxType::class);
    }

    public function families(): BelongsToMany
    {
        return $this->belongsToMany(Family::class);
    }
}
