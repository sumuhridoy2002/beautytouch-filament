<?php

use App\Http\Controllers\Api\V1\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->name('auth.')->group(function (): void {
    Route::post('send-otp', [AuthController::class, 'sendOtp'])->name('send-otp');
    Route::post('verify-otp', [AuthController::class, 'verifyOtp'])->name('verify-otp');

    Route::middleware(['auth:sanctum', 'customer.auth'])->group(function (): void {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('me', [AuthController::class, 'me'])->name('me');
    });
});
