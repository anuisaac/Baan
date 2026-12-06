<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

// Public routes (anyone can view posts)
Route::get('/', [ PostController::class, 'index'  ])->name('posts.index');
Route::get('/posts/view/{id}', [ PostController::class, 'show' ] )->name('view.post');

// Protected routes (must be logged in)
Route::middleware('auth')->group(function () {
    Route::get('/post', [ PostController::class, 'post' ] )->name('posts.create');
    Route::post('/post', [ PostController::class, 'store' ]);
    Route::get('post/edit/{id}', [ PostController::class, 'edit' ])->name('edit.post');
    Route::put('posts/{id}', [ PostController::class, 'update' ] )->name('update.post');
    Route::delete('post/{id}', [ PostController::class, 'delete' ] )->name('delete.post');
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
