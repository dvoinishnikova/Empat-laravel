<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;

Route::prefix('item')->name('item.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/create', [ProductController::class, 'create'])->name('create');
    Route::post('/', [ProductController::class, 'store'])->name('store');
    Route::get('/{id}', [ProductController::class, 'show'])->name('show');
});
