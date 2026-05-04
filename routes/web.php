<?php
use Illuminate\Support\Facades\Route;

// Public blog
Route::get('/', [\App\Http\Controllers\PostController::class, 'index'])->name('blog.index');
Route::get('/post/{slug}', [\App\Http\Controllers\PostController::class, 'show'])->name('blog.show');

// Auth
Auth::routes();

// Admin Panel
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::resource('posts', \App\Http\Controllers\Admin\PostController::class);
});
