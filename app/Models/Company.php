<?php

namespace App\Models;

use App\Domain\Entities\Companies\Company as CompanyEntity;
use App\Observers\CompanyObserver;
use App\Traits\Shareable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Company extends Model
{
    use HasFactory, Shareable, SoftDeletes;

    protected static function booted(): void
    {
        static::observe(CompanyObserver::class);
    }

    protected $fillable = [
        'name',
        'cif',
        'website',
        'brand_color',
        'base_currency_id',
    ];

    public function settings(): HasOne
    {
        return $this->hasOne(CompanySetting::class);
    }

    public function baseCurrency(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Currency::class, 'base_currency_id');
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function addresses()
    {
        return $this->morphMany(Address::class, 'addressable');
    }

    public function contacts()
    {
        return $this->morphMany(Contact::class, 'contactable');
    }

    public function bankAccounts()
    {
        return $this->morphMany(BankAccount::class, 'bankable');
    }

    /**
     * Get the company's logo.
     */
    public function logo()
    {
        return $this->morphOne(Image::class, 'imageable')->where('type', 'logo');
    }

    /**
     * Get the company's favicon.
     */
    public function favicon()
    {
        return $this->morphOne(Image::class, 'imageable')->where('type', 'favicon');
    }

    public function toEntity(): CompanyEntity
    {
        return CompanyEntity::fromPrimitives($this);
    }

    public function paymentMethods(): HasMany
    {
        return $this->hasMany(PaymentMethod::class);
    }

    public function stores(): HasMany
    {
        return $this->hasMany(Store::class);
    }

    public function numberSeries(): HasMany
    {
        return $this->hasMany(NumberSeries::class);
    }

    public function taxTypes(): HasMany
    {
        return $this->hasMany(TaxType::class);
    }

    public function taxRates(): HasMany
    {
        return $this->hasMany(TaxRate::class);
    }

    public function families(): HasMany
    {
        return $this->hasMany(Family::class);
    }

    /**
     * Get the licensed modules for this company (synced from Landlord).
     */
    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(Module::class);
    }

    /**
     * Override the Shareable trait's scope to filter Company by id instead of company_id
     * since Company is the root entity, not a child.
     */
    public function scopeForActiveCompany($query)
    {
        $activeCompanyId = \Illuminate\Support\Facades\Auth::user()->active_company_id;

        return $query->where('id', $activeCompanyId);
    }
}
