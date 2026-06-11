<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('posts.index');
});

// Rute Posts yang bisa diakses publik (index)
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');

// Group rute yang membutuhkan login
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Post Routes: Semua user yang login bisa membuat/edit/hapus artikel
    Route::resource('posts', PostController::class)->except(['index', 'show']);

    // Comments: Semua user yang login bisa komentar, edit, hapus
    Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::patch('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

// Rute Post Show (publik) ditaruh paling bawah agar tidak crash dengan /posts/create
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');
