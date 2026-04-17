<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login.index');
});

Route::post('/login', [LoginController::class, 'login']);
Route::post('/register', [LoginController::class, 'register']);
Route::post('/recover', [LoginController::class, 'recover']);
Route::post('/update-profile', [LoginController::class, 'update'])->middleware('auth');
Route::get('/profile', [LoginController::class, 'profile'])->middleware('auth');
Route::get('/logout', [LoginController::class, 'logout'])->middleware('auth');
