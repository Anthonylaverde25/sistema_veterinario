<?php

namespace App\Providers;

use App\Domain\Interfaces\Roles\RoleRepositoryInterface;
use App\Domain\Interfaces\Users\UserRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Repositories\Role\EloquentRoleRepository;
use App\Infrastructure\Persistence\Eloquent\Repositories\User\EloquentUserRepository;
use App\Models\Admin\Tenant;
use App\Services\Admin\TenantResolverService;
use Illuminate\Http\Request;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Partner
        $this->app->bind(
            \App\Domain\Interfaces\Partner\PartnerRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\Partner\EloquentPartnerRepositoryCrud::class
        );
        // Employee
        $this->app->bind(
            \App\Domain\Interfaces\Employee\EmployeeRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\Employee\EloquentEmployeeRepository::class
        );
        // JobPosition
        $this->app->bind(
            \App\Domain\Interfaces\JobPosition\JobPositionRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\JobPosition\EloquentJobPositionRepository::class
        );
        // Repository bindings
        $this->app->bind(
            UserRepositoryInterface::class,
            EloquentUserRepository::class
        );

        $this->app->bind(
            RoleRepositoryInterface::class,
            EloquentRoleRepository::class
        );

        $this->app->bind(
            \App\Domain\Interfaces\BankAccounts\BankAccountRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\BankAccount\EloquentBankAccountRepository::class
        );

        $this->app->bind(
            \App\Domain\Interfaces\Companies\CompanyRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\Company\EloquentCompanyRepository::class
        );

        $this->app->bind(
            \App\Domain\Interfaces\Companies\CompanyRepositoryActionInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\Company\EloquentCompanyActions::class
        );

        $this->app->bind(
            \App\Domain\Interfaces\Addresses\AddressRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\Address\EloquentAddressRepository::class
        );

        $this->app->bind(
            \App\Domain\Interfaces\Contacts\ContactRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\Contact\EloquentContactRepository::class
        );

        $this->app->bind(
            \App\Domain\Interfaces\PaymentMethods\PaymentMethodRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\PaymentMethod\EloquentPaymentMethodRepositoryCrud::class
        );

        $this->app->bind(
            \App\Domain\Interfaces\PaymentMethods\PaymentMethodRepositoryActionInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\PaymentMethod\EloquentPaymentMethodRepositoryActions::class
        );

        $this->app->bind(
            \App\Domain\Interfaces\Stores\StoreRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\Store\EloquentStoreRepositoryCrud::class
        );

        $this->app->bind(
            \App\Domain\Interfaces\Stores\StoreRepositoryInterfaceAction::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\Store\EloquentStoreRepositoryAction::class
        );

        $this->app->bind(
            \App\Domain\Interfaces\DocumentTypes\DocumentTypeRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\DocumentType\EloquentDocumentTypeRepositoryCrud::class
        );

        $this->app->bind(
            \App\Domain\Interfaces\DocumentTypes\DocumentTypeRepositoryActionInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\DocumentType\EloquentDocumentTypeRepositoryAction::class
        );

        $this->app->bind(
            \App\Domain\Interfaces\NumberSeries\NumberSeriesRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\NumberSeries\EloquentNumberSeriesRepositoryCrud::class
        );

        $this->app->bind(
            \App\Domain\Interfaces\TaxType\TaxTypeRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\TaxType\EloquentTaxTypeRepositoryCrud::class
        );

        $this->app->bind(
            \App\Domain\Interfaces\TaxType\TaxTypeRepositoryInterfaceAction::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\TaxType\EloquentTaxTypeRepositoryAction::class
        );

        $this->app->bind(
            \App\Domain\Interfaces\TaxRate\TaxRateRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\TaxRate\EloquentTaxRateRepositoryCrud::class
        );

        $this->app->bind(
            \App\Domain\Interfaces\Family\FamilyRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\Family\EloquentFamilyRepositoryCrud::class
        );

        $this->app->bind(
            \App\Domain\Interfaces\Family\FamilyRepositoryInterfaceAction::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\Family\EloquentFamilyRepositoryAction::class
        );

        $this->app->singleton(TenantResolverService::class);

        // Currency
        $this->app->bind(
            \App\Domain\Interfaces\Currency\CurrencyRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\Currency\EloquentCurrencyRepository::class
        );

        // Exchange Rate
        $this->app->bind(
            \App\Domain\Interfaces\ExchangeRate\ExchangeRateRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\ExchangeRate\EloquentExchangeRateRepository::class
        );

        // UnitType
        $this->app->bind(
            \App\Domain\Interfaces\UnitType\UnitTypeRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\UnitType\EloquentUnitTypeRepositoryCrud::class
        );

        // Unit
        $this->app->bind(
            \App\Domain\Interfaces\Unit\UnitRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\Unit\EloquentUnitRepositoryCrud::class
        );

        // Category
        $this->app->bind(
            \App\Domain\Interfaces\Category\CategoryRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\Category\EloquentCategoryRepositoryCrud::class
        );

        // Item
        $this->app->bind(
            \App\Domain\Interfaces\Item\ItemRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\Item\EloquentItemRepositoryCrud::class
        );

        // InventoryStock
        $this->app->bind(
            \App\Domain\Interfaces\InventoryStock\InventoryStockRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\InventoryStock\EloquentInventoryStockRepositoryCrud::class
        );

        // StockMovement
        $this->app->bind(
            \App\Domain\Interfaces\StockMovement\StockMovementRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\StockMovement\EloquentStockMovementRepository::class
        );

        // Document
        $this->app->bind(
            \App\Domain\Interfaces\Document\DocumentRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\Document\EloquentDocumentRepositoryCrud::class
        );

        // Payment
        $this->app->bind(
            \App\Domain\Interfaces\Document\PaymentRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\Document\EloquentPaymentRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \App\Models\Document::observe(\App\Observers\DocumentObserver::class);
        Request::macro('tenant', function (): ?Tenant {
            return $this->attributes->get('tenant');
        });
    }
}
