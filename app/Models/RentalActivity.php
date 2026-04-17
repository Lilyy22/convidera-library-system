<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RentalActivity extends Model
{
    protected $fillable = [
        'rental_id',
        'event_type',
        'event_date',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'event_date' => 'date',
        'event_type' => 'string',
    ];

    public function rental(): BelongsTo
    {
        return $this->belongsTo(Rental::class);
    }
}
