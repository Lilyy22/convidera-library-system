<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'isbn',
        'title',
        'description',    
        'author',
        'publisher',
        'publication_year',
        'genre',   
        'total_copies',
        'available_copies',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'publication_year' => 'integer',
        'total_copies'     => 'integer',
        'available_copies' => 'integer',
    ];

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }
}
