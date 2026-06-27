<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ItemSerial extends Model
{
    use HasFactory;

    protected $table = 'item_serials';

    protected $fillable = [
        'item_id',
        'batch_id',
        'serial_number',
        'store_id',
        'status',
        'purchase_line_id',
        'sale_line_id',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function purchaseLine(): BelongsTo
    {
        return $this->belongsTo(DocumentLine::class, 'purchase_line_id');
    }

    public function saleLine(): BelongsTo
    {
        return $this->belongsTo(DocumentLine::class, 'sale_line_id');
    }

    public function stockMovements(): BelongsToMany
    {
        return $this->belongsToMany(StockMovement::class, 'stock_movement_serials');
    }

    public function returns(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ItemSerialReturn::class, 'item_serial_id');
    }
}
