<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// Public routes (anyone can view posts)
Route::get('/', [ PostController::class, 'index'  ])->name('posts.index');
Route::get('/posts/view/{id}', [ PostController::class, 'show' ] )->name('posts.view');

// Protected routes (must be logged in)
Route::middleware('auth')->group(function () {
    Route::get('/posts/create', [ PostController::class, 'create' ] )->name('posts.create');
    Route::post('/posts', [ PostController::class, 'store' ])->name('posts.store');
    Route::get('posts/{post}/edit', [ PostController::class, 'edit' ])->name('posts.edit');
    Route::put('posts/{post}', [ PostController::class, 'update' ] )->name('posts.update');
    Route::delete('post/{id}', [ PostController::class, 'delete' ] )->name('posts.delete');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
