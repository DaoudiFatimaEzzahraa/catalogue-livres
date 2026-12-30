<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookPriceController extends Controller
{
    public function __invoke(Request $request, Book $book): JsonResponse
    {
        $data = $request->validate([
            'price' => ['required', 'numeric', 'min:0' , 'max:999999.99' , 'decimal:0,2'],
        ]);
        $book->price = $data['price'];
        $book->save();
        return response()->json([
            'id' => $book->getKey(),
            'price' => $book->price,
        ]);
    }
}
