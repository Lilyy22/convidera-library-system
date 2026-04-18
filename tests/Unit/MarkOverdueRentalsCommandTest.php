<?php

namespace Tests\Unit;

use App\Contracts\RentalServiceInterface;
use Mockery;
use Tests\TestCase;

/**
 * The Artisan command depends on RentalServiceInterface (SOLID: depend on abstractions).
 * We swap the binding for a mock so this test stays fast and does not need a database.
 */
class MarkOverdueRentalsCommandTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();

        parent::tearDown();
    }

    public function test_command_delegates_overdue_work_to_rental_service(): void
    {
        $mock = Mockery::mock(RentalServiceInterface::class);
        $mock->shouldReceive('markOverdueRentals')
            ->once()
            ->andReturn(3);

        $this->app->instance(RentalServiceInterface::class, $mock);

        $this->artisan('rentals:mark-overdue')
            ->assertExitCode(0)
            ->expectsOutputToContain('Updated rentals: 3.');
    }
}
