<?php
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CategoryController;

Route::get('/', fn () => redirect()->route('books.index'));
//Route::resource('books', BookController::class)
//    ->only(['index', 'show']);
//    Route::resource('books', BookController::class)
//    ->except(['index', 'show']);

Route::resource('books', BookController::class);


Route::resource('authors', AuthorController::class);
Route::resource('categories', CategoryController::class);