<?php

namespace App\Contracts;

use App\Models\Book;

interface BookServiceInterface
{
    public function create(array $data): Book;
}

