<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;


class Book extends Model
{
    use HasUuids;

    protected $table = 'books';
    public $incrementing = false;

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
        'created_by'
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
