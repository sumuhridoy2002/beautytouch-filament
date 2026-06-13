<?php

use App\Http\Controllers\Api\V1\BannerController;
use App\Http\Controllers\Api\V1\BrandController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\ProductController;
use Illuminate\Support\Facades\Route;

Route::prefix('categories')->name('categories.')->group(function (): void {
    Route::get('/', [CategoryController::class, 'index'])->name('index');
    Route::get('{slug}', [CategoryController::class, 'show'])->name('show');
});

Route::prefix('brands')->name('brands.')->group(function (): void {
    Route::get('/', [BrandController::class, 'index'])->name('index');
    Route::get('{slug}', [BrandController::class, 'show'])->name('show');
});

Route::prefix('products')->name('products.')->group(function (): void {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('search', [ProductController::class, 'search'])->name('search');
    Route::get('{slug}', [ProductController::class, 'show'])->name('show');
});

Route::get('banners', [BannerController::class, 'index'])->name('banners.index');
