<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Domain\Interfaces\Department\DepartmentRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\Department\EloquentDepartmentRepositoryCrud::class
        );

        $this->app->bind(
            \App\Domain\Interfaces\FileType\FileTypeRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\FileType\EloquentFileTypeRepositoryCrud::class
        );

        $this->app->bind(
            \App\Domain\Interfaces\File\FileRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\File\EloquentFileRepository::class
        );

        $this->app->bind(
            \App\Domain\Interfaces\Document\DocumentRepositoryInterface::class,
            \App\Infrastructure\Persistence\Eloquent\Repositories\Document\EloquentDocumentRepositoryCrud::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
