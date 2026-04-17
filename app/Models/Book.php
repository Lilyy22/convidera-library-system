<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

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

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when(
                $filters['search'] ?? null,
                fn (Builder $builder, string $search): Builder => $builder->where(function (Builder $nested) use ($search): void {
                    $nested->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%")
                        ->orWhere('genre', 'like', "%{$search}%")
                        ->orWhere('publisher', 'like', "%{$search}%")
                        ->orWhere('isbn', 'like', "%{$search}%");
                })
            )
            ->when(
                $filters['title'] ?? null,
                fn (Builder $builder, string $title): Builder => $builder->where('title', 'like', "%{$title}%")
            )
            ->when(
                $filters['author'] ?? null,
                fn (Builder $builder, string $author): Builder => $builder->where('author', 'like', "%{$author}%")
            )
            ->when(
                $filters['genre'] ?? null,
                fn (Builder $builder, string $genre): Builder => $builder->where('genre', 'like', "%{$genre}%")
            )
            ->when(
                $filters['publisher'] ?? null,
                fn (Builder $builder, string $publisher): Builder => $builder->where('publisher', 'like', "%{$publisher}%")
            )
            ->when(
                $filters['publication_year'] ?? null,
                fn (Builder $builder, int $year): Builder => $builder->where('publication_year', $year)
            );
    }
}
