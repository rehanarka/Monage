<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;

Route::get('/', function () {
    return view('auth.register');
});
Route::post('/', [AuthController::class, 'register'])->name('register.post');

Route::get('/login', function(){
    return view('auth.login');  
})->name('login');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/auth/google/redirect', [AuthController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');

Route::middleware('auth')->group(function () {
    Route::get('/profile', function(){
        return view('fitur.profile');
    });
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::post('/dashboard', [DashboardController::class, 'store'])->name('dashboard.store');
    Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::put('/profile', [ProfileController::class, 'updatePassword'])->name('profile.passwordChange');
    Route::post('/profile/otp', [ProfileController::class, 'sendOtp'])->name('profile.password.otp');
    Route::put('/profile/email', [ProfileController::class, 'updateEmail'])->name('profile.emailChange');
});