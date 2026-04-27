<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UserManagementController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes - vorelpos
|--------------------------------------------------------------------------
*/

// Dashboard Admin
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// CRUD Produk
Route::resource('products', ProductController::class);

// Manajemen User (Kasir & Pembeli)
Route::get('users', [UserManagementController::class, 'index'])->name('users.index');
Route::get('users/{user}', [UserManagementController::class, 'show'])->name('users.show');

// (Opsional) Route lain bisa ditambahkan di sini:
// Route::get('/reports', [ReportController::class, 'index'])->name('reports');
// Route::get('/users', [UserController::class, 'index'])->name('users');