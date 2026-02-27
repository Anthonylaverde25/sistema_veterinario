<?php

namespace App\Models;

use App\Domain\Enums\PartnerType;
use App\Domain\Enums\TaxRelationType;
use App\Traits\Shareable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Partner extends Model
{
    use Shareable, LogsActivity, HasFactory;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['name', 'vat_number', 'type', 'credit_available'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected $fillable = [
        'company_id',
        'name',
        'comercial_name',
        'vat_number',
        'cif',
        'payment_method_id',
        'type',
        'credit_available',
        'grouped_billing',
        'currency_id',
    ];

    protected $casts = [
        'type' => PartnerType::class,
        'credit_available' => 'boolean',
        'grouped_billing' => 'boolean',
    ];

    public function roles(): HasMany
    {
        return $this->hasMany(PartnerRole::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function addresses(): MorphMany
    {
        return $this->morphMany(Address::class, 'addressable');
    }

    public function contacts(): MorphMany
    {
        return $this->morphMany(Contact::class, 'contactable');
    }

    public function bankAccounts(): MorphMany
    {
        return $this->morphMany(BankAccount::class, 'bankable');
    }

    public function taxes(): BelongsToMany
    {
        return $this->belongsToMany(TaxRate::class, 'partner_tax_rates')
            ->withPivot('type')
            ->withTimestamps();
    }

    public function saleTaxes(): BelongsToMany
    {
        return $this->taxes()->wherePivot('type', TaxRelationType::SALE->value);
    }

    public function purchaseTaxes(): BelongsToMany
    {
        return $this->taxes()->wherePivot('type', TaxRelationType::PURCHASE->value);
    }


}
