<?php

use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function (): void {
    Route::inertia('dashboard', 'admin/Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
