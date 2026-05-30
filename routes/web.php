<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'home']);

Route::get('/search', [ProductController::class, 'search']);

Route::get('/category/{category}', [ProductController::class, 'category'])
    ->where('category', '[a-z0-9-]+');

Route::get('/product/{category}/{slug}', [ProductController::class, 'show'])
    ->where('category', '[a-z0-9-]+')
    ->where('slug', '[a-z0-9-]+');

Route::get('/cart', [CartController::class, 'index']);
Route::post('/cart/add', [CartController::class, 'add']);
Route::post('/cart/update', [CartController::class, 'update']);
Route::post('/cart/remove', [CartController::class, 'remove']);
