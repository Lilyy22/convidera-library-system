<?php

namespace App\Services;

use App\Contracts\BookServiceInterface;
use App\Models\Book;
use Illuminate\Support\Facades\Log;

class BookService implements BookServiceInterface
{
    public function create(array $data): Book
    {
        
        return Book::create($data);
    }
}
