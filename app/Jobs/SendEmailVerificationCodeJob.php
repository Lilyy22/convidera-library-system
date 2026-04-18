<?php

namespace App\Jobs;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendEmailVerificationCodeJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public array $backoff = [30, 120, 300];

    public function __construct(
        private readonly int $userId,
        private readonly string $code,
        private readonly string $expiresAt
    ) {}

    public function handle(): void
    {
        $user = User::query()->find($this->userId);

        if (! $user) {
            return;
        }

        $expiresAt = Carbon::parse($this->expiresAt);

        Mail::raw(
            "Your verification code is {$this->code}. It expires at {$expiresAt->toDateTimeString()}.",
            function ($message) use ($user): void {
                $message->to($user->email, $user->name)
                    ->subject('Library System verification code');
            }
        );
    }
}
