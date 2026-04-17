<?php

namespace App\Http\Controllers;

use App\Contracts\RentalServiceInterface;
use App\Http\Requests\ExtendRentalRequest;
use App\Http\Requests\ReturnRentalRequest;
use App\Http\Requests\StoreRentalRequest;
use App\Http\Resources\RentalActivityResource;
use App\Http\Resources\RentalResource;
use App\Models\Rental;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class RentalController extends Controller
{
    public function __construct(private RentalServiceInterface $rentalService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Rental::class);
        $perPage = (int) $request->query('per_page', 15);

        $rentals = $this->rentalService->listForUser(
            $request->user(),
            max(1, min($perPage, 100))
        );

        return RentalResource::collection($rentals);
    }

    public function show(Rental $rental): RentalResource
    {
        $this->authorize('view', $rental);

        return new RentalResource($this->rentalService->find($rental));
    }

    public function myRentals(Request $request): AnonymousResourceCollection
    {
        $perPage = (int) $request->query('per_page', 15);
        $rentals = $this->rentalService->listOwnedByUser(
            $request->user(),
            max(1, min($perPage, 100))
        );

        return RentalResource::collection($rentals);
    }

    public function activities(Request $request, Rental $rental): AnonymousResourceCollection
    {
        $this->authorize('view', $rental);
        $perPage = (int) $request->query('per_page', 15);
        $activities = $this->rentalService->listActivities(
            $rental,
            max(1, min($perPage, 100))
        );

        return RentalActivityResource::collection($activities);
    }

    public function store(StoreRentalRequest $request): RentalResource
    {
        $this->authorize('create', Rental::class);
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;
        $data['rent_date'] = now()->toDateString();
        $data['due_date'] = now()->addDays(14)->toDateString();
        $data['status'] = 'active';
        $data['extensions_count'] = 0;
        $data['created_by'] = $request->user()->id;

        return new RentalResource($this->rentalService->create($data));
    }

    public function returnBook(ReturnRentalRequest $request, Rental $rental): RentalResource
    {
        $this->authorize('returnBook', $rental);

        return new RentalResource(
            $this->rentalService->returnBook($rental, $request->user()->id)
        );
    }

    public function extend(ExtendRentalRequest $request, Rental $rental): RentalResource
    {
        $this->authorize('extend', $rental);

        return new RentalResource(
            $this->rentalService->extend($rental, $request->user()->id)
        );
    }

    public function complete(ReturnRentalRequest $request, Rental $rental): RentalResource
    {
        $this->authorize('returnBook', $rental);

        return new RentalResource(
            $this->rentalService->returnBook($rental, $request->user()->id)
        );
    }

    public function markOverdue(Request $request)
    {
        $this->authorize('markOverdue', Rental::class);
        $updatedCount = $this->rentalService->markOverdueRentals();

        return response()->json([
            'message' => 'Overdue status update completed.',
            'updated_count' => $updatedCount,
        ]);
    }
}
