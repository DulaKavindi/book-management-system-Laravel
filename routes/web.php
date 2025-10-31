<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\BookTransactionController;
use App\Http\Controllers\UsersController;

Route::get('/', [BookController::class, 'index'])->name('books.index');

Route::resource('books', BookController::class);

// Users management
Route::resource('users', UsersController::class)->except(['show']);

// Borrow/Return form page
Route::get('/borrow', [BookTransactionController::class, 'form'])->name('borrow.form');

// Form-based issuing and returning
Route::post('/borrow/issue', [BookTransactionController::class, 'issueFromForm'])->name('borrow.issue');
Route::post('/borrow/return', [BookTransactionController::class, 'returnFromForm'])->name('borrow.return');

// Routes for issuing and returning books
Route::post('/books/{book}/issue', [BookTransactionController::class, 'issue'])->name('books.issue');
Route::post('/books/{book}/return', [BookTransactionController::class, 'return'])->name('books.return');
