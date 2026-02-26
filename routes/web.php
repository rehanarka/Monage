<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('auth.register');
});
Route::post('/', [AuthController::class, 'register'])->name('register.post');

Route::get('/login', function(){
    return view('auth.login');  
});

Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/auth/google/redirect', [AuthController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');

Route::GET('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');