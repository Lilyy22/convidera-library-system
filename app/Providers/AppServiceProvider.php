<?php

namespace App\Providers;

use App\Contracts\AuthServiceInterface;
use App\Contracts\RentalServiceInterface;
use App\Contracts\UserServiceInterface;
use App\Contracts\EmailVerificationServiceInterface;
use App\Events\UserRegistered;
use App\Listeners\IssueEmailVerificationCode;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use App\Contracts\BookServiceInterface;
use App\Services\AuthService;
use App\Services\BookService;
use App\Services\EmailVerificationService;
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
        $this->app->bind(EmailVerificationServiceInterface::class, EmailVerificationService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ResetPassword::createUrlUsing(function (object $notifiable, string $token): string {
            $email = $notifiable->getEmailForPasswordReset();
            $base = config('app.frontend_password_reset_url');

            if (is_string($base) && $base !== '') {
                $separator = str_contains($base, '?') ? '&' : '?';

                return rtrim($base, '?&').$separator.http_build_query([
                    'token' => $token,
                    'email' => $email,
                ]);
            }

            return url('/').'?'.http_build_query([
                'token' => $token,
                'email' => $email,
            ]);
        });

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

        RateLimiter::for('email-verification', function (Request $request): Limit {
            $perMinute = (int) env('THROTTLE_EMAIL_VERIFICATION_PER_MINUTE', 5);

            return Limit::perMinute(max(1, $perMinute))
                ->by(optional($request->user())->id ?: $request->ip());
        });

        RateLimiter::for('forgot-password', function (Request $request): Limit {
            $perMinute = (int) env('THROTTLE_FORGOT_PASSWORD_PER_MINUTE', 5);

            return Limit::perMinute(max(1, $perMinute))
                ->by(sha1($request->ip().'|'.$request->path()));
        });

        Event::listen(UserRegistered::class, IssueEmailVerificationCode::class);
    }
}
