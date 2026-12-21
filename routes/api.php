<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\booksController;
use App\Http\Controllers\CategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');



Route::controller(AuthController::class)->group(function () {
    Route::post('/register', 'register');
    Route::post('/login', 'login');
    Route::delete('/logout', 'destroy')->middleware('auth:sanctum');
});


Route::controller(CategoryController::class)
    ->middleware('auth:sanctum')->group(function () {
        Route::get('/category/{id}', 'show');
        Route::post('/category', 'store');
        Route::put('/category/{id}', 'update');
        Route::delete('/category/{id}', 'destroy');
    });



Route::controller(booksController::class)
    ->middleware('auth:sanctum')
    ->group(function () {

        Route::get('books/{id}', 'show');
        Route::post('books', 'store');
        Route::put('books/{id}', 'update');
        Route::delete('books/{id}', 'destroy');
    });