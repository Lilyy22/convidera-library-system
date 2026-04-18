<?php

namespace Tests\Feature;

use App\Jobs\SendEmailVerificationCodeJob;
use App\Models\EmailVerificationCode;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Queue;
use Laravel\Sanctum\Sanctum;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;
use Tests\TestCase;

#[RequiresPhpExtension('pdo_sqlite')]
class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_register_dispatches_verification_job_and_stores_code(): void
    {
        Queue::fake();

        $response = $this->postJson('/api/register', [
            'name' => 'Code User',
            'email' => 'code-user@example.com',
            'password' => 'supersecret123',
        ]);

        $response->assertCreated();

        $user = User::query()->where('email', 'code-user@example.com')->firstOrFail();

        $this->assertDatabaseHas('email_verification_codes', [
            'user_id' => $user->id,
        ]);

        Queue::assertPushed(SendEmailVerificationCodeJob::class);
    }

    public function test_authenticated_user_can_verify_email_with_valid_code(): void
    {
        $user = User::factory()->user()->create([
            'email_verified_at' => null,
        ]);

        Sanctum::actingAs($user);

        EmailVerificationCode::query()->create([
            'user_id' => $user->id,
            'code_hash' => Hash::make('123456'),
            'expires_at' => now()->addMinutes(10),
            'sent_at' => now(),
            'attempts_count' => 0,
        ]);

        $response = $this->postJson('/api/email-verification/verify', [
            'code' => '123456',
        ]);

        $response->assertOk()
            ->assertJsonPath('message', 'Email verification completed successfully.');

        $this->assertNotNull($user->fresh()->email_verified_at);
    }
}
