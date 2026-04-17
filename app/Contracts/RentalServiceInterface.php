<?php

namespace App\Contracts;

use App\Models\Rental;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface RentalServiceInterface
{
    public function listForUser(User $user, int $perPage = 15): LengthAwarePaginator;
    public function listOwnedByUser(User $user, int $perPage = 15): LengthAwarePaginator;
    public function listActivities(Rental $rental, int $perPage = 15): LengthAwarePaginator;

    public function find(Rental $rental): Rental;

    public function create(array $data): Rental;

    public function extend(Rental $rental, int $updatedBy): Rental;

    public function returnBook(Rental $rental, int $updatedBy): Rental;

    public function markOverdueRentals(): int;
}
