<?php


use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::post('/api/register', [AuthController::class, 'register'])->name('register');
});

