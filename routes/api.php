<?php

use App\Http\Controllers\BookPriceController;
use App\Http\Controllers\CatalogueSessionController;
use App\Http\Controllers\Api\BookController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::apiResource('/books', BookController::class)
        ->only(['index', 'show']);
});

Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('/user', [CatalogueSessionController::class, 'me']);

    Route::patch('/books/{book}', BookPriceController::class)
        ->can('updatePrice', 'book');
});