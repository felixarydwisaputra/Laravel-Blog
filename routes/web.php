<?php

use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [PostController::class, 'index'])->name('dashboard');
    Route::post('/dashboard', [PostController::class, 'store']);
    Route::get('/dashboard/create', [PostController::class, 'create']);
    Route::get('/dashboard/{post:slug}/edit', [PostController::class, 'edit']);
    Route::patch('/dashboard/{post:slug}', [PostController::class, 'update']);
    Route::delete('/dashboard/{post:slug}', [PostController::class, 'destroy']);
    Route::get('/dashboard/{post:slug}', [PostController::class, 'show']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/upload', [ProfileController::class, 'upload']);
});

require __DIR__.'/auth.php';
