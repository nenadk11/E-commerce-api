<?php

use App\Http\Controllers\Admin\AttributesController;
use App\Http\Controllers\Admin\BrandsController;
use App\Http\Controllers\Admin\CategoriesController;
use App\Http\Controllers\Admin\CustomersController;
use App\Http\Controllers\Admin\OrdersController;
use App\Http\Controllers\Admin\ProductsController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::inertia('dashboard', 'admin/Dashboard')->name('dashboard');
    Route::resource('products', ProductsController::class);
    Route::resource('categories', CategoriesController::class);
    Route::resource('brands', BrandsController::class);
    Route::resource('attributes', AttributesController::class);
    Route::get('orders', [OrdersController::class, 'index'])->name('orders.index');
    Route::get('customers', [CustomersController::class, 'index'])->name('customers.index');
});

require __DIR__.'/settings.php';
