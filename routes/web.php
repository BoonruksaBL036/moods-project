<?php

use App\Http\Controllers\MoodController;
use Illuminate\Support\Facades\Route;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth routes
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

// Protected routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/moods', [MoodController::class, 'index'])->name('moods.index');
    Route::get('/moods/create', [MoodController::class, 'create'])->name('moods.create');
    Route::post('/moods', [MoodController::class, 'store'])->name('moods.store');
    Route::get('/moods/{mood}/edit', [MoodController::class, 'edit'])->name('moods.edit');
    Route::put('/moods/{mood}', [MoodController::class, 'update'])->name('moods.update');
    Route::delete('/moods/{mood}', [MoodController::class, 'destroy'])->name('moods.destroy');
});
