<?php

namespace Tests\Feature;

use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;
use Tests\TestCase;

/**
 * Feature tests hit the real HTTP stack: routing, middleware, Form Requests, and services.
 * We seed roles first because registration assigns the default "user" role from the database.
 *
 * phpunit.xml uses sqlite :memory:; enable the pdo_sqlite extension in PHP, or run tests
 * against Postgres by overriding DB_* env for the test run.
 */
#[RequiresPhpExtension('pdo_sqlite')]
class AuthRegisterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
    }

    public function test_guest_can_register_with_valid_payload(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Ada Lovelace',
            'email' => 'ada@example.com',
            'password' => 'correcthorsebatterystaple',
        ]);

        $response->assertCreated()
            ->assertJsonPath('user.name', 'Ada Lovelace')
            ->assertJsonPath('user.email', 'ada@example.com')
            ->assertJsonPath('user.role_name', 'user')
            ->assertJsonStructure([
                'user' => ['id', 'name', 'email', 'role_id', 'role_name'],
                'token',
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'ada@example.com',
        ]);
    }
}
