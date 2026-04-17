<?php

namespace App\Services;

use App\Contracts\RentalServiceInterface;
use App\Models\Book;
use App\Models\Rental;
use App\Models\RentalActivity;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RentalService implements RentalServiceInterface
{
    public function listForUser(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return Rental::query()
            ->with(['book', 'rentalActivities'])
            ->when(
                ! $user->hasRole('admin') && ! $user->hasRole('staff'),
                fn ($query) => $query->where('user_id', $user->id)
            )
            ->latest()
            ->paginate($perPage);
    }

    public function listOwnedByUser(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return Rental::query()
            ->with(['book', 'rentalActivities'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate($perPage);
    }

    public function listActivities(Rental $rental, int $perPage = 15): LengthAwarePaginator
    {
        return $rental->rentalActivities()
            ->latest()
            ->paginate($perPage);
    }

    public function find(Rental $rental): Rental
    {
        return $rental->load(['book', 'user', 'rentalActivities']);
    }

    public function create(array $data): Rental
    {
        return DB::transaction(function () use ($data): Rental {
            $hasOverdueRental = Rental::query()
                ->where('user_id', $data['user_id'])
                ->where('status', 'overdue')
                ->exists();

            if ($hasOverdueRental) {
                throw ValidationException::withMessages([
                    'user_id' => ['Rental denied: user has overdue rentals and must return them first.'],
                ]);
            }

            $activeRentalsCount = Rental::query()
                ->where('user_id', $data['user_id'])
                ->whereIn('status', ['active', 'extended', 'overdue'])
                ->count();

            if ($activeRentalsCount >= 5) {
                throw ValidationException::withMessages([
                    'user_id' => ['Rental denied: user reached the maximum active rental limit of 5 books.'],
                ]);
            }

            $book = Book::query()
                ->lockForUpdate()
                ->findOrFail($data['book_id']);

            if ($book->available_copies < 1) {
                throw ValidationException::withMessages([
                    'book_id' => ['Rental denied: this book is currently unavailable.'],
                ]);
            }

            $book->decrement('available_copies');

            $rental = Rental::query()->create($data);

            $this->createActivity(
                $rental->id,
                'active',
                'Rental created.',
                $data['created_by']
            );

            return $rental->load(['book', 'user', 'rentalActivities']);
        });
    }

    public function extend(Rental $rental, int $updatedBy): Rental
    {
        return DB::transaction(function () use ($rental, $updatedBy): Rental {
            $lockedRental = Rental::query()
                ->lockForUpdate()
                ->findOrFail($rental->id);

            if ($lockedRental->status === 'returned') {
                throw ValidationException::withMessages([
                    'rental' => ['Extension denied: this rental is already completed.'],
                ]);
            }

            if ($lockedRental->status === 'overdue') {
                throw ValidationException::withMessages([
                    'rental' => ['Extension denied: overdue rentals cannot be extended.'],
                ]);
            }

            if ($lockedRental->extensions_count >= 2) {
                throw ValidationException::withMessages([
                    'rental' => ['Extension denied: maximum extension limit reached (2 of 2).'],
                ]);
            }

            $extensionDays = $lockedRental->extensions_count === 0 ? 7 : 3;
            $newExtensionCount = $lockedRental->extensions_count + 1;
            $currentDueDate = Carbon::parse($lockedRental->due_date);
            $newDueDate = $currentDueDate->copy()->addDays($extensionDays)->toDateString();

            $lockedRental->update([
                'due_date' => $newDueDate,
                'status' => 'extended',
                'extensions_count' => $newExtensionCount,
                'updated_by' => $updatedBy,
            ]);

            $this->createActivity(
                $lockedRental->id,
                'extended',
                "Rental extended by {$extensionDays} days ({$newExtensionCount}/2).",
                $updatedBy
            );

            return $lockedRental->fresh()->load(['book', 'user', 'rentalActivities']);
        });
    }

    public function returnBook(Rental $rental, int $updatedBy): Rental
    {
        if ($rental->status === 'returned') {
            return $rental;
        }

        return DB::transaction(function () use ($rental, $updatedBy): Rental {
            $book = Book::query()
                ->lockForUpdate()
                ->findOrFail($rental->book_id);

            $book->increment('available_copies');

            $rental->update([
                'status' => 'returned',
                'return_date' => now()->toDateString(),
                'updated_by' => $updatedBy,
            ]);

            $this->createActivity(
                $rental->id,
                'returned',
                'Book returned.',
                $updatedBy
            );

            return $rental->fresh()->load(['book', 'user', 'rentalActivities']);
        });
    }

    public function markOverdueRentals(): int
    {
        $today = Carbon::today()->toDateString();

        return DB::transaction(function () use ($today): int {
            $rentals = Rental::query()
                ->whereIn('status', ['active', 'extended'])
                ->whereDate('due_date', '<', $today)
                ->lockForUpdate()
                ->get();

            foreach ($rentals as $rental) {
                $rental->update(['status' => 'overdue']);

                $this->createActivity(
                    $rental->id,
                    'overdue',
                    'Rental automatically marked overdue.',
                    $rental->updated_by ?? $rental->created_by
                );
            }

            return $rentals->count();
        });
    }

    private function createActivity(
        int $rentalId,
        string $eventType,
        string $notes,
        int $actorId
    ): void {
        RentalActivity::query()->create([
            'rental_id' => $rentalId,
            'event_type' => $eventType,
            'event_date' => now()->toDateString(),
            'notes' => $notes,
            'created_by' => $actorId,
            'updated_by' => $actorId,
        ]);
    }
}
