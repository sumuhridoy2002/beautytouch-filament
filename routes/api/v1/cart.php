<?php

use App\Http\Controllers\Api\V1\CartController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'customer.auth'])->prefix('cart')->name('cart.')->group(function (): void {
    Route::get('/', [CartController::class, 'show'])->name('show');
    Route::post('items', [CartController::class, 'addItem'])->name('items.store');
    Route::put('items/{cartItem}', [CartController::class, 'updateItem'])->name('items.update');
    Route::delete('items/{cartItem}', [CartController::class, 'removeItem'])->name('items.destroy');
    Route::delete('/', [CartController::class, 'clear'])->name('clear');
});
