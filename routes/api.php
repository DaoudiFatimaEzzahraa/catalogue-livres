<?php

use Illuminate\Http\Controllers\Api\BookController;
use Illuminate\Support\Facades\Route;

Route::name('api.')->group(function () {
    Route::apiResource('/books', BookController::class)
    ->only(['index', 'show']);
});
