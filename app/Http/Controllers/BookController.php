<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Contracts\BookServiceInterface;
use App\Http\Requests\StoreBookRequest;
use App\Http\Resources\BookResource;
use Illuminate\Support\Facades\Log;

class BookController extends Controller
{
    public function __construct(BookServiceInterface $bookService)
    {
        $this->bookService = $bookService;
    }

    public function store(StoreBookRequest $request)
    {
        Log::info('I failed here...');
        $data = $request->validated();
        $book = $this->bookService->create($data);
        return new BookResource($book);
    }
}
