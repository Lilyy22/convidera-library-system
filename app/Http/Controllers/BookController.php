<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Contracts\BookServiceInterface;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Http\Resources\BookResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class BookController extends Controller
{
    public function __construct(private BookServiceInterface $bookService) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Book::class);
        $perPage = (int) $request->query('per_page', 15);
        $books = $this->bookService->listForUser(
            $request->user(),
            max(1, min($perPage, 100))
        );

        return BookResource::collection($books);
    }

    public function show(Book $book): BookResource
    {
        $this->authorize('view', $book);
        return new BookResource($this->bookService->find($book));
    }

    public function store(StoreBookRequest $request): BookResource
    {
        $this->authorize('create', Book::class);
        $data = $request->validated();
        $data['created_by'] = $request->user()->id;
        $book = $this->bookService->create($data);

        return new BookResource($book);
    }

    public function update(UpdateBookRequest $request, Book $book): BookResource
    {
        $this->authorize('update', $book);
        $data = $request->validated();
        $data['updated_by'] = $request->user()->id;

        return new BookResource($this->bookService->update($book, $data));
    }

    public function destroy(Book $book): Response
    {
        $this->authorize('delete', $book);
        $this->bookService->delete($book);

        return response()->noContent();
    }
}
