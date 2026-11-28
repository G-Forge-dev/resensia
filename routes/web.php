<?php

use App\Http\Controllers\BookCoverController;
use Illuminate\Support\Facades\Route;

Route::livewire('/', 'pages::home')->name('home');

Route::get('books/{book}/cover', BookCoverController::class)->name('books.cover');

Route::livewire('books/{book}', 'pages::books.show')->name('books.show');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::livewire('admin', 'pages::admin.books')->name('admin');
});

require __DIR__.'/settings.php';
