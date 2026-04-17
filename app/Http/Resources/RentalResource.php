<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RentalResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'book_id' => $this->book_id,
            'rent_date' => $this->rent_date,
            'due_date' => $this->due_date,
            'return_date' => $this->return_date,
            'status' => $this->status,
            'extensions_count' => $this->extensions_count,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'book' => [
                'id' => $this->book?->id,
                'title' => $this->book?->title,
                'author' => $this->book?->author,
                'isbn' => $this->book?->isbn,
            ],
            'activities' => $this->rentalActivities
                ? $this->rentalActivities->map(fn ($activity) => [
                    'id' => $activity->id,
                    'event_type' => $activity->event_type,
                    'event_date' => $activity->event_date,
                    'notes' => $activity->notes,
                    'created_by' => $activity->created_by,
                    'updated_by' => $activity->updated_by,
                ])->values()
                : [],
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
