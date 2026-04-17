<?php

namespace App\Providers;

use App\Contracts\AuthServiceInterface;
use App\Contracts\RentalServiceInterface;
use Illuminate\Support\ServiceProvider;
use App\Contracts\BookServiceInterface;
use App\Services\AuthService;
use App\Services\BookService;
use App\Services\RentalService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AuthServiceInterface::class, AuthService::class);
        $this->app->bind(BookServiceInterface::class, BookService::class);
        $this->app->bind(RentalServiceInterface::class, RentalService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
