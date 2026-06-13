<?php

namespace App\Models;

use App\Traits\Shareable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Document extends Model
{
    use HasFactory, LogsActivity, Shareable, SoftDeletes;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'subtotal', 'tax_total', 'total', 'partner_id'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected $fillable = [
        'company_id',
        'document_type_id',
        'number_series_id',
        'operation',
        'item_type',
        'partner_id',
        'document_status_id',
        'issue_date',
        'due_date',
        'year',
        'series',
        'number',
        'number_serie',
        'external_reference',
        'currency_id',
        'exchange_rate',
        'subtotal',
        'discount_total',
        'tax_total',
        'total',
        'partner_snapshot',
        'billing_snapshot',
        'notes',
        'meta',
        'created_by',
        'issued_by',
        'updated_by',
        'cancelled_by',
        'issued_at',
        'cancelled_at',
        'notes',
        'meta',
        'created_by',
        'issued_by',
        'updated_by',
        'cancelled_by',
        'issued_at',
        'cancelled_at',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'due_date' => 'date',
        'partner_snapshot' => 'array',
        'billing_snapshot' => 'array',
        'meta' => 'array',
        'exchange_rate' => 'decimal:8',
        'subtotal' => 'decimal:4',
        'discount_total' => 'decimal:4',
        'tax_total' => 'decimal:4',
        'total' => 'decimal:4',
        'issued_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    /** Documentos de los que procede este documento (Albaranes -> Factura) */
    public function predecessors(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(self::class, 'document_links', 'child_document_id', 'parent_document_id')
            ->withPivot('relation_type', 'meta')
            ->withTimestamps();
    }

    /** Documentos generados a partir de este documento (Presupuesto -> Albaranes) */
    public function successors(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(self::class, 'document_links', 'parent_document_id', 'child_document_id')
            ->withPivot('relation_type', 'meta')
            ->withTimestamps();
    }

    /** Relaciones de Auditoría */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function issuer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function canceller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function lines(): HasMany
    {
        return $this->hasMany(DocumentLine::class);
    }

    public function taxSummaries(): HasMany
    {
        return $this->hasMany(DocumentTaxSummary::class);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(DocumentStatus::class, 'document_status_id');
    }

    public function documentType(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class);
    }

    public function numberSeries(): BelongsTo
    {
        return $this->belongsTo(NumberSeries::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(DocumentPayment::class, 'document_id');
    }

    public function routes(): BelongsToMany
    {
        return $this->belongsToMany(Route::class, 'route_documents')
            ->withPivot(['sort_order', 'delivery_status', 'delivery_notes', 'delivered_at'])
            ->withTimestamps();
    }
}
