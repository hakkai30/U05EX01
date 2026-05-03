<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', [PostController::class, 'index'])->name('posts.index');
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
Route::put('/posts/{id}', [PostController::class, 'update'])->name('posts.update');
Route::delete('/posts/{id}', [PostController::class, 'destroy'])->name('posts.destroy');

Route::post('/favorites', [PostController::class, 'saveFavorite'])->name('favorites.store');
Route::get('/favorites', [PostController::class, 'favorites'])->name('favorites.index');
Route::delete('/favorites/{id}', [PostController::class, 'removeFavorite'])->name('favorites.destroy');
