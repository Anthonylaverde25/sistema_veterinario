<?php

namespace App\Models;

use App\Traits\Shareable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory, Shareable;

    protected $fillable = [
        'company_id',
        'sku',
        'name',
        'image',
        'type',
        'unit_id',
        'category_id',
        'family_id',
        'sale_price',
        'purchase_price',
        'is_active',
        'attributes',
    ];

    protected $casts = [
        'sale_price' => 'decimal:4',
        'purchase_price' => 'decimal:4',
        'is_active' => 'boolean',
        'attributes' => 'array',
    ];

    public function company(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function unit(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function category(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function family(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Family::class);
    }

    public function partners()
    {
        return $this->belongsToMany(Partner::class, 'item_partner')
            ->withPivot('is_default')
            ->withTimestamps();
    }

    public function physicalProfile()
    {
        return $this->hasOne(ItemPhysicalProfile::class);
    }

    public function serviceProfile()
    {
        return $this->hasOne(ItemServiceProfile::class);
    }

    public function costs()
    {
        return $this->hasMany(ItemCost::class);
    }

    public function inventory()
    {
        return $this->hasMany(InventoryStock::class);
    }

    public function taxes()
    {
        return $this->belongsToMany(TaxRate::class, 'item_tax_rates');
    }

    public function getProfileAttribute()
    {
        return $this->type === 'physical' ? $this->physicalProfile : $this->serviceProfile;
    }

    public function getTotalStockAttribute()
    {
        if (array_key_exists('total_stock', $this->attributes)) {
            return (float) $this->attributes['total_stock'];
        }

        if ($this->relationLoaded('inventory')) {
            return (float) $this->inventory->sum('quantity_on_hand');
        }

        return (float) $this->inventory()->sum('quantity_on_hand');
    }
}
