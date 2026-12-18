<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BorrowingController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/', fn () => redirect()->route('books.index'));
Route::resource('books', BookController::class);
Route::resource('members', MemberController::class);
Route::patch('borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])->name('borrowings.return');
Route::resource('borrowings', BorrowingController::class);
