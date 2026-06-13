<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\RouteStatus;
use App\Traits\Shareable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Route extends Model
{
    use HasFactory, Shareable, SoftDeletes;

    protected $fillable = [
        'company_id',
        'code',
        'status',
        'employee_id',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'status' => RouteStatus::class,
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function documents(): BelongsToMany
    {
        return $this->belongsToMany(Document::class, 'route_documents')
            ->withPivot(['sort_order', 'delivery_status', 'delivery_notes', 'delivered_at'])
            ->withTimestamps();
    }
}
