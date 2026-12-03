<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class BookController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $books = Book::query()
            ->orderByDesc('id')
            ->get();

        return BookResource::collection($books);
    }
    public function show(Book $book): BookResource
    {
        return new BookResource($book);
    }
}
