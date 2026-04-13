<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Rental extends Model
{
    use HasUuids;

    protected $table = 'rentals';
    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'book_id',
        'rent_date',
        'due_date',
        'return_date',
        'status',
        'extensions_count',
    ];

    protected $casts = [
        'rent_date' => 'date',
        'due_date'  => 'date',
        'return_date' => 'date',
        'status' => 'string',
        'extensions_count' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function rentalActivities(): HasMany
    {
        return $this->hasMany(RentalActivity::class);
    }
}
