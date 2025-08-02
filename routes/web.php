<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Login route (redirects to Google OAuth)
Route::get('/login', function () {
    return redirect()->route('google.login');
})->name('login');

// Google OAuth routes
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback'])->name('google.callback');

// Dashboard and Google API routes (protected by auth middleware)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/google/calendar', [GoogleController::class, 'calendar'])->name('google.calendar');
    Route::get('/google/gmail', [GoogleController::class, 'gmail'])->name('google.gmail');
    Route::get('/google/tasks', [GoogleController::class, 'tasks'])->name('google.tasks');
});

// Logout route
Route::post('/logout', function () {
    auth()->logout();
    return redirect('/');
})->name('logout');
