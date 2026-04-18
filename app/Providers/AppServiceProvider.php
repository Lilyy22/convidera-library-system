<?php

namespace App\Providers;

use App\Contracts\AuthServiceInterface;
use App\Contracts\RentalServiceInterface;
use App\Contracts\UserServiceInterface;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        RateLimiter::for('public-auth', function (Request $request): Limit {
            $perMinute = (int) env('THROTTLE_PUBLIC_AUTH_PER_MINUTE', 10);

            return Limit::perMinute(max(1, $perMinute))
                ->by(sha1($request->ip().'|'.$request->path()));
        });

        RateLimiter::for('api', function (Request $request): Limit {
            $perMinute = (int) env('THROTTLE_API_PER_MINUTE', 120);

            return Limit::perMinute(max(1, $perMinute))
                ->by(optional($request->user())->id ?: $request->ip());
        });

        RateLimiter::for('admin', function (Request $request): Limit {
            $perMinute = (int) env('THROTTLE_ADMIN_PER_MINUTE', 60);

            return Limit::perMinute(max(1, $perMinute))
                ->by(optional($request->user())->id ?: $request->ip());
        });
    }
}
