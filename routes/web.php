<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Chào mừng đến với Phú Xuân Blog';
});

Route::get('/about', function() {
    return '<h1>Về chúng tôi</h1><p>Đại học Phú Xuân</p>';
});

use App\Http\Controllers\PostController;

Route::get('/', [PostController::class, 'index']);

Route::resource('posts', PostController::class);

// trashed

Route::get('/posts/trashed', [PostController::class, 'trashed'])->name('posts.trashed');
Route::get('/posts/{id}/restore', [PostController::class, 'restore'])->name('posts.restore');

