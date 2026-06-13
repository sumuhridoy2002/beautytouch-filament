<?php

use App\Http\Controllers\Api\V1\OrderController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'customer.auth'])->prefix('orders')->name('orders.')->group(function (): void {
    Route::post('checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::get('/', [OrderController::class, 'index'])->name('index');
    Route::get('{orderNumber}', [OrderController::class, 'show'])->name('show');
});
