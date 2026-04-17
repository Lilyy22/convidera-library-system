<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rental extends Model
{
    protected $fillable = [
        'user_id',
        'book_id',
        'rent_date',
        'due_date',
        'return_date',
        'status',
        'extensions_count',
        'created_by',
        'updated_by',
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

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
