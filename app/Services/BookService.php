<?php

namespace App\Services;

use App\Contracts\BookServiceInterface;
use App\Models\Book;
use Illuminate\Support\Facades\Log;

class BookService implements BookServiceInterface
{
    public function create(array $data): Book
    {
        Log::info('I failed here');
        return Book::create($data);
    }
}
