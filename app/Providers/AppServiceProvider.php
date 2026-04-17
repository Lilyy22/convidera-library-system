<?php

namespace App\Providers;

use App\Contracts\AuthServiceInterface;
use App\Contracts\RentalServiceInterface;
use App\Contracts\UserServiceInterface;
use Illuminate\Support\ServiceProvider;
use App\Contracts\BookServiceInterface;
use App\Services\AuthService;
use App\Services\BookService;
use App\Services\RentalService;
use App\Services\UserService;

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
        $this->app->bind(UserServiceInterface::class, UserService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
