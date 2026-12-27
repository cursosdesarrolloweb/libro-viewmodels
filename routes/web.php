<?php

use App\Http\Controllers\Panel;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/panel/products');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');

Route::prefix('panel')->name('panel.')->group(function () {
    Route::get('/', Panel\DashboardController::class)->name('dashboard');
    Route::get('/categories', [Panel\CategoryController::class, 'index'])->name('categories.index');
    Route::get('/products', [Panel\ProductController::class, 'index'])->name('products.index');

    Route::controller(Panel\ProductController::class)->prefix('products')->name('products.')->group(function () {
        Route::middleware('can:create,App\Models\Product')
            ->group(function () {
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
            });

        Route::middleware('can:update,product')
            ->group(function () {
                Route::get('/{product}/edit', 'edit')->name('edit');
                Route::put('/{product}', 'update')->name('update');
            });
    });
});
