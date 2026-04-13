<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\BookServiceInterface;
use App\Services\BookService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(BookServiceInterface::class, BookService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
