<?php

namespace App\Services;

use App\Contracts\EmailVerificationServiceInterface;
use App\Jobs\SendEmailVerificationCodeJob;
use App\Models\EmailVerificationCode;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class EmailVerificationService implements EmailVerificationServiceInterface
{
    public function issueCodeForRegistration(User $user): void
    {
        $this->issueCode($user, false);
    }

    public function resendCode(User $user): void
    {
        $this->issueCode($user, true);
    }

    public function verifyCode(User $user, string $code): void
    {
        if ($user->email_verified_at !== null) {
            throw ValidationException::withMessages([
                'email' => ['Verification not required: this email address is already verified.'],
            ]);
        }

        DB::transaction(function () use ($user, $code): void {
            /** @var EmailVerificationCode|null $verificationCode */
            $verificationCode = EmailVerificationCode::query()
                ->where('user_id', $user->id)
                ->whereNull('used_at')
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (! $verificationCode) {
                throw ValidationException::withMessages([
                    'code' => ['Verification failed: request a new code and try again.'],
                ]);
            }

            if ($verificationCode->expires_at->isPast()) {
                $verificationCode->update(['used_at' => now()]);

                throw ValidationException::withMessages([
                    'code' => ['Verification failed: code has expired. Request a new code.'],
                ]);
            }

            $maxAttempts = max(1, (int) env('EMAIL_VERIFICATION_MAX_ATTEMPTS', 5));

            if ($verificationCode->attempts_count >= $maxAttempts) {
                $verificationCode->update(['used_at' => now()]);

                throw ValidationException::withMessages([
                    'code' => ['Verification failed: maximum attempts reached. Request a new code.'],
                ]);
            }

            $verificationCode->increment('attempts_count');
            $verificationCode->refresh();

            if (! Hash::check($code, $verificationCode->code_hash)) {
                if ($verificationCode->attempts_count >= $maxAttempts) {
                    $verificationCode->update(['used_at' => now()]);
                }

                throw ValidationException::withMessages([
                    'code' => ['Verification failed: invalid code.'],
                ]);
            }

            $verificationCode->update(['used_at' => now()]);
            $user->update(['email_verified_at' => now()]);
        });
    }

    private function issueCode(User $user, bool $enforceResendGuards): void
    {
        if ($user->email_verified_at !== null) {
            throw ValidationException::withMessages([
                'email' => ['Verification not required: this email address is already verified.'],
            ]);
        }

        DB::transaction(function () use ($user, $enforceResendGuards): void {
            $now = now();
            $cooldownSeconds = max(0, (int) env('EMAIL_VERIFICATION_RESEND_COOLDOWN_SECONDS', 60));
            $maxSendsPerHour = max(1, (int) env('EMAIL_VERIFICATION_MAX_SENDS_PER_HOUR', 5));
            $ttlMinutes = max(1, (int) env('EMAIL_VERIFICATION_CODE_TTL_MINUTES', 10));

            $latestCode = EmailVerificationCode::query()
                ->where('user_id', $user->id)
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if ($enforceResendGuards && $latestCode) {
                if ($latestCode->sent_at->addSeconds($cooldownSeconds)->isFuture()) {
                    throw ValidationException::withMessages([
                        'code' => ['Resend denied: please wait before requesting another code.'],
                    ]);
                }

                $sentInLastHour = EmailVerificationCode::query()
                    ->where('user_id', $user->id)
                    ->where('sent_at', '>=', $now->copy()->subHour())
                    ->count();

                if ($sentInLastHour >= $maxSendsPerHour) {
                    throw ValidationException::withMessages([
                        'code' => ['Resend denied: hourly verification code limit reached.'],
                    ]);
                }
            }

            EmailVerificationCode::query()
                ->where('user_id', $user->id)
                ->whereNull('used_at')
                ->update(['used_at' => $now]);

            $plainCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
            $expiresAt = Carbon::now()->addMinutes($ttlMinutes);

            EmailVerificationCode::query()->create([
                'user_id' => $user->id,
                'code_hash' => Hash::make($plainCode),
                'expires_at' => $expiresAt,
                'sent_at' => $now,
                'attempts_count' => 0,
            ]);

            SendEmailVerificationCodeJob::dispatch($user->id, $plainCode, $expiresAt->toIso8601String());
        });
    }
}
