<?php

namespace App\Console\Commands;

use App\Contracts\RentalServiceInterface;
use Illuminate\Console\Command;

class MarkOverdueRentalsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rentals:mark-overdue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark due rentals as overdue';

    public function __construct(private readonly RentalServiceInterface $rentalService)
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $updatedCount = $this->rentalService->markOverdueRentals();

        $this->info("Overdue marking complete. Updated rentals: {$updatedCount}.");

        return self::SUCCESS;
    }
}
