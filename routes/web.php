<?php
use Illuminate\Support\Facades\Route; // ✅ Make sure this is here
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
Route::get('/', function () {
    return redirect('/authors');
});

Route::resource('authors', AuthorController::class);
Route::resource('books', BookController::class);
