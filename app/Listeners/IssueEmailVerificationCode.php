<?php

namespace App\Listeners;

use App\Contracts\EmailVerificationServiceInterface;
use App\Events\UserRegistered;

class IssueEmailVerificationCode
{
    public function __construct(private readonly EmailVerificationServiceInterface $emailVerificationService) {}

    public function handle(UserRegistered $event): void
    {
        $this->emailVerificationService->issueCodeForRegistration($event->user);
    }
}
