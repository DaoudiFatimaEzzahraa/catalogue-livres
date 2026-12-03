<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class BookController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $sort = $request->query('sort', 'recent');
        $query = match($sort) {
            'title' => Book::query()->orderBy('title')->orderBy('id'),
            'recent' => Book::query()->orderByDesc('id'),
            default => abort(400, 'le tri doit être title ou recent'),
        };

        return BookResource::collection($query->get());
    }
    public function show(Book $book): BookResource
    {
        return new BookResource($book);
    }
}
