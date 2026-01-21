<?php

namespace App\Providers;

use App\Domain\Interfaces\Users\UserRepositoryInterface;
use App\Domain\Interfaces\Roles\RoleRepositoryInterface;
use App\Infrastructure\Persistence\Eloquent\Repositories\EloquentRoleRepository;
use App\Infrastructure\Persistence\Eloquent\Repositories\EloquentUserRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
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
            \App\Infrastructure\Persistence\Eloquent\Repositories\EloquentBankAccountRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
