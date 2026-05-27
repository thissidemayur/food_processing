<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\RawMaterial\RawMaterialController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile — required by Breeze navigation
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin only
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class);
        Route::resource('suppliers', SupplierController::class);
    });

    // Raw Materials
    Route::middleware(['permission:raw-materials.view'])->group(function () {
        Route::resource('raw-materials', RawMaterialController::class);
    });

    // Batches
    Route::middleware(['permission:batches.view'])->group(function () {
        Route::resource('batches', \App\Http\Controllers\Batch\BatchController::class)
            ->except(['edit', 'update']);

        // Status transition — separate endpoint, separate permission
        Route::post(
            'batches/{batch}/transition',
            [\App\Http\Controllers\Batch\BatchController::class, 'transition']
        )->name('batches.transition')->middleware('permission:batches.transition-status');
    });

});

require __DIR__ . '/auth.php';