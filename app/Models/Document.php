<?php

namespace App\Models;

use App\Traits\Shareable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Document extends Model
{
    use HasFactory, SoftDeletes, Shareable, LogsActivity;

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
        'parent_document_id',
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

    /** Relación con el documento padre (en caso de devoluciones) */
    public function parentDocument(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_document_id');
    }

    /** Documentos hijos (devoluciones generadas a partir de este documento) */
    public function childDocuments(): HasMany
    {
        return $this->hasMany(self::class, 'parent_document_id');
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
}
