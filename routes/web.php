<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index']);
Route::get('/', [ProductController::class, 'index']);
Route::get('/posts', [PostController::class, 'index']);