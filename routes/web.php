<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\SocialiteController;
use Illuminate\Support\Facades\Route;

Route::controller(LoginController::class)->group(function () {
    Route::get('/', 'showLoginForm')->name('login');
    Route::middleware('guest')->group(function () {
        Route::post('/login', 'login')->name('login.submit');
        Route::post('/register', 'register')->name('register.submit');
        Route::get('/forgot-password', 'showForgotForm')->name('password.request');
        Route::post('/forgot-password', 'forgotPassword')->name('password.email');
        Route::get('/reset-password/{token}', 'showResetPasswordForm')->name('password.reset');
        Route::post('/reset-password', 'resetPassword')->name('password.update');
    });
    Route::middleware('auth')->group(function () {
        Route::get('/profile', 'profile')->name('profile.show');
        Route::get('/logout', 'logout')->name('logout');
    });
});

Route::controller(SocialiteController::class)->group(function () {
    Route::get('/auth/google/redirect', 'redirect')->name('google.redirect');
    Route::get('/auth/google/callback', 'callback')->name('google.callback');
    Route::middleware('guest')->group(function () {
        Route::get('/auth/google/complete-profile', 'showGoogleCompleteProfile')->name('google.complete-profile.show');
        Route::post('/auth/google/complete-profile', 'completeGoogleProfile')->name('google.complete-profile.store');
    });
});
    

