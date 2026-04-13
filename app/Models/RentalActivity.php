<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class RentalActivity extends Model
{
    use HasUuids;

    protected $table = 'rental_activities';
    public $incrementing = false;

    protected $fillable = [
        'rental_id',
        'event_type',
        'event_date',
        'notes',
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
