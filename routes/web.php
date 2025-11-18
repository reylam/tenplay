<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GamesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth', 'status')->group(function () {
    Route::get('/', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::prefix('profile')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('profile.index');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/edit', [ProfileController::class, 'update'])->name('profile.update');
        Route::get('/friends', [ProfileController::class, 'friend'])->name('profile.friend');
    });
    Route::get('/@{username}', [ProfileController::class, 'search'])->name('profile.search');
    Route::prefix('game')->group(function () {
        Route::get('/{slug}', [GamesController::class, 'read']);
    });
    Route::post('/search', [SearchController::class, 'search'])->name('search');

    Route::post('/add-friend', [ProfileController::class, 'addFriend'])->name('add-friend');
    Route::post('/unfriend/{id}', [ProfileController::class, 'unfriend'])->name('unfriend');
});
Route::put('/update-status', [ProfileController::class, 'updateStatus'])->name('update-status');

Route::middleware('guest')->group(function () {
    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');

    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');
});




Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
