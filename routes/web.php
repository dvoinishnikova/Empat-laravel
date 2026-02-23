<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;

Route::get('/', [ItemController::class, 'index']);

Route::get('/item/{id}', [ItemController::class, 'show']);

Route::get('/create', [ItemController::class, 'create']);

Route::post('/store', [ItemController::class, 'store']);