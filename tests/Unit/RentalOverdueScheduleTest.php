<?php

namespace Tests\Unit;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Contracts\Console\Kernel as ConsoleKernelContract;
use Tests\TestCase;

/**
 * Scheduled tasks are defined in routes/console.php. That file is loaded when the console
 * kernel bootstraps (not necessarily on every web request), so we bootstrap it explicitly
 * and then assert the schedule contains our overdue command.
 */
class RentalOverdueScheduleTest extends TestCase
{
    public function test_rentals_mark_overdue_command_is_on_the_schedule(): void
    {
        $this->app->make(ConsoleKernelContract::class)->bootstrap();

        $schedule = $this->app->make(Schedule::class);

        $commandStrings = collect($schedule->events())
            ->map(fn ($event) => $event->command)
            ->filter()
            ->values();

        $this->assertTrue(
            $commandStrings->contains(fn (string $command): bool => str_contains($command, 'rentals:mark-overdue')),
            'Expected scheduled command containing "rentals:mark-overdue". Got: '
            .$commandStrings->implode(' | ')
        );
    }
}
